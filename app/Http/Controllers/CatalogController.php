<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Rental;
use App\Services\RentalAvailability;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function home(): View
    {
        return view('welcome', [
            'categories' => Category::withCount('items')->orderBy('id')->take(5)->get(),
            'popularItems' => Item::with('category')->withAvailability()->withCount('rentals')
                ->withAvg('reviews', 'rating')->withCount('reviews')
                ->orderByDesc('rentals_count')->orderBy('id')->take(4)->get(),
        ]);
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'required_with:end_date', 'date_format:Y-m-d', 'after_or_equal:today'],
            'end_date' => ['nullable', 'required_with:start_date', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ]);

        $hasAvailabilityRange = filled($filters['start_date'] ?? null) && filled($filters['end_date'] ?? null);
        $itemsQuery = Item::with('category')->withAvg('reviews', 'rating')->withCount('reviews');

        if ($hasAvailabilityRange) {
            $itemsQuery->withAvailabilityBetweenDates($filters['start_date'], $filters['end_date']);
        } else {
            $itemsQuery->withAvailability();
        }

        $items = $itemsQuery
            ->when($filters['q'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('brand', 'like', '%'.$search.'%')
                        ->orWhere('description', 'like', '%'.$search.'%');
                });
            })
            ->when($filters['category'] ?? null, function (Builder $query, string $slug): void {
                $query->whereHas('category', fn (Builder $category): Builder => $category->where('slug', $slug));
            })
            ->orderBy('name')->orderBy('id')->paginate(12)->withQueryString();

        if ($hasAvailabilityRange) {
            $items->getCollection()->each(fn (Item $item) => $item->setReservedQuantityForDateRange($filters['start_date'], $filters['end_date']));
        }

        return view('catalog.index', [
            'items' => $items,
            'categories' => Category::withCount('items')->orderBy('name')->get(),
            'hasAvailabilityRange' => $hasAvailabilityRange,
        ]);
    }

    public function show(Request $request, Item $item): View
    {
        $filters = $request->validate([
            'start_date' => ['nullable', 'required_with:end_date', 'date_format:Y-m-d', 'after_or_equal:today'],
            'end_date' => ['nullable', 'required_with:start_date', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'review_sort' => ['nullable', 'in:latest,rating_high,rating_low'],
        ]);
        $hasAvailabilityRange = filled($filters['start_date'] ?? null) && filled($filters['end_date'] ?? null);
        $item->load('category');
        $item->loadAvg('reviews', 'rating');
        $item->loadCount('reviews');
        $reviewSort = $filters['review_sort'] ?? 'latest';
        $reviewsQuery = $item->reviews()->with('rental.user');

        match ($reviewSort) {
            'rating_high' => $reviewsQuery->orderByDesc('rating')->latest('id'),
            'rating_low' => $reviewsQuery->orderBy('rating')->latest('id'),
            default => $reviewsQuery->latest('id'),
        };

        $reviews = $reviewsQuery->paginate(10, ['*'], 'reviews_page')->withQueryString();
        if ($hasAvailabilityRange) {
            $item->load(['rentals' => function (BelongsToMany $rentals) use ($filters): void {
                $rentals->whereIn('status', Rental::RESERVING_STATUSES)
                    ->whereDate('start_date', '<=', $filters['end_date'])
                    ->whereDate('end_date', '>=', $filters['start_date']);
            }]);
            $item->setReservedQuantityForDateRange($filters['start_date'], $filters['end_date']);
        } else {
            $item->loadSum(['rentals as reserved_quantity' => function (Builder $query): void {
                $query->whereIn('status', Rental::RESERVING_STATUSES)
                    ->whereDate('start_date', '<=', today())->whereDate('end_date', '>=', today());
            }], 'rental_items.qty');
        }

        return view('catalog.show', compact('item', 'hasAvailabilityRange', 'reviews', 'reviewSort'));
    }

    public function availability(Item $item, Request $request, RentalAvailability $availability): JsonResponse
    {
        $filters = $request->validate([
            'month' => ['required', 'date_format:Y-m'],
        ]);

        $startDate = CarbonImmutable::parse($filters['month'].'-01')->startOfMonth();
        $endDate = $startDate->endOfMonth();
        $days = $availability->availabilityByDay($item, $startDate, $endDate);

        return response()->json([
            'month' => $startDate->format('Y-m'),
            'days' => collect($days)->map(
                fn (int $stock, string $date): array => ['date' => $date, 'available_stock' => $stock],
            )->values(),
        ]);
    }
}
