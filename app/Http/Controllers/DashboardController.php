<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $role = $request->user()->getRoleNames()->first();
        $rentals = Rental::query()->when(
            ! $request->user()->can('view_all_rentals'),
            fn ($query) => $query->where('user_id', $request->user()->id),
        );

        $stats = match ($role) {
            'superadmin' => ['Pengguna' => User::count(), 'Barang' => Item::count(), 'Penyewaan' => Rental::count()],
            'kasir' => ['Menunggu verifikasi' => Payment::where('status', 'pending')->count(), 'Terverifikasi' => Payment::where('status', 'verified')->count()],
            'staf_gudang' => [
                'Jenis barang' => Item::count(),
                'Siap diambil' => Rental::where('status', 'approved')->count(),
                'Sedang dipakai' => Rental::where('status', 'rented')->count(),
                'Terlambat kembali' => Rental::where('status', 'rented')->whereDate('end_date', '<', today())->count(),
            ],
            default => ['Penyewaan saya' => (clone $rentals)->count(), 'Menunggu' => (clone $rentals)->where('status', 'pending')->count(), 'Sedang dipakai' => (clone $rentals)->where('status', 'rented')->count()],
        };

        $canViewGraphs = $request->user()->can('view_dashboard_graphs');
        $chart = [
            'months' => [],
            'status_counts' => [],
            'max_count' => 0,
            'max_revenue' => 0,
        ];

        if ($canViewGraphs) {
            $startMonth = CarbonImmutable::now()->startOfMonth()->subMonths(11);
            $rentalRows = (clone $rentals)
                ->where('created_at', '>=', $startMonth)
                ->get(['created_at', 'total_price', 'status']);
            $monthly = collect(range(0, 11))->mapWithKeys(function (int $offset) use ($startMonth): array {
                $month = $startMonth->addMonths($offset);

                return [$month->format('Y-m') => ['label' => $month->translatedFormat('M'), 'count' => 0, 'revenue' => 0]];
            });

            foreach ($rentalRows as $rental) {
                $key = $rental->created_at->format('Y-m');

                if (! $monthly->has($key)) {
                    continue;
                }

                $month = $monthly[$key];
                $month['count']++;
                $month['revenue'] += (float) $rental->total_price;
                $monthly[$key] = $month;
            }

            $chart['months'] = $monthly->values()->all();
            $chart['max_count'] = max(1, collect($chart['months'])->max('count'));
            $chart['max_revenue'] = max(1, collect($chart['months'])->max('revenue'));
            $chart['status_counts'] = $rentalRows
                ->countBy('status')
                ->map(fn (int $count, string $status): array => ['status' => $status, 'count' => $count])
                ->sortByDesc('count')
                ->values()
                ->all();
        }

        return view('dashboard', [
            'role' => $role,
            'stats' => $stats,
            'recentRentals' => $rentals->with(['items', 'user', 'payment'])->latest('id')->take(5)->get(),
            'chart' => $chart,
            'canViewGraphs' => $canViewGraphs,
        ]);
    }
}
