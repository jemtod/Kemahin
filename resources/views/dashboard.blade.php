<x-app-layout>
    <x-slot name="title">Beranda akun</x-slot>
    <x-slot name="header">
        <p class="eyebrow mb-2">{{ ['superadmin' => 'Superadmin', 'staf_gudang' => 'Staf gudang', 'kasir' => 'Kasir', 'penyewa' => 'Penyewa'][$role] ?? ucfirst($role) }}</p>
        <h1 class="font-display text-3xl sm:text-4xl">Halo, {{ auth()->user()->name }}.</h1>
        <p class="muted mt-3">{{ $role === 'penyewa' ? 'Rencana perjalanan dan perlengkapanmu, mulai dari sini.' : 'Mari cek perlengkapan dan perjalanan yang perlu diurus hari ini.' }}</p>
    </x-slot>
    <div class="page-shell py-8 sm:py-10">
        <section class="surface mb-8 flex flex-col justify-between gap-5 p-5 sm:flex-row sm:items-center sm:p-7">
            <div><h2 class="font-display text-2xl">{{ $role === 'penyewa' ? 'Sudah ada tujuan berikutnya?' : 'Mulai dari yang perlu diurus.' }}</h2><p class="muted mt-2 text-sm">{{ $role === 'penyewa' ? 'Lihat katalog, tentukan tanggal, dan susun bekal perjalanan.' : 'Buka daftar untuk melihat detail dan memperbarui data.' }}</p></div>
            <div class="flex shrink-0 flex-wrap gap-3">
                @if ($role === 'superadmin')
                    <a href="{{ route('users.index') }}" class="btn-primary">Kelola pengguna</a><a href="{{ route('roles.index') }}" class="btn-secondary">Kelola role</a>
                @elseif ($role === 'staf_gudang')
                    <a href="{{ route('items.index') }}" class="btn-primary">Kelola barang</a><a href="{{ route('rentals.scan') }}" class="btn-secondary">Pindai QR</a>
                @elseif ($role === 'kasir')
                    <a href="{{ route('payments.index') }}" class="btn-primary">Periksa pembayaran</a><a href="{{ route('fine-payments.index') }}" class="btn-secondary">Denda & kerusakan</a>
                @else
                    <a href="{{ route('catalog.index') }}" class="btn-primary">Cari perlengkapan</a><a href="{{ route('rentals.index') }}" class="btn-secondary">Penyewaan saya</a>
                @endif
            </div>
        </section>
        @if (! empty($stats))
            <dl class="mb-10 grid grid-cols-2 gap-6 border-y border-[var(--line)] py-6 md:grid-cols-4">
                @foreach ($stats as $label => $value)
                    <div><dt class="muted text-sm">{{ $label }}</dt><dd class="mt-2 font-display text-3xl">{{ $value }}</dd></div>
                @endforeach
            </dl>
        @endif
        @if($canViewGraphs)
            <section class="mb-10 grid gap-5 lg:grid-cols-[minmax(0,1.6fr)_minmax(16rem,1fr)]" aria-labelledby="dashboard-chart-heading">
                <div class="surface p-5 sm:p-7">
                    <div class="flex flex-wrap items-end justify-between gap-3">
                        <div><p class="eyebrow">12 bulan terakhir</p><h2 id="dashboard-chart-heading" class="mt-1 font-display text-2xl">Aktivitas penyewaan</h2></div>
                        <p class="muted text-sm">Jumlah pesanan per bulan</p>
                    </div>
                    <div class="mt-7 flex h-56 items-end gap-2 border-b border-[var(--line)] sm:gap-3">
                        @foreach($chart['months'] as $month)
                            @php($height = $month['count'] > 0 ? max(8, round(($month['count'] / $chart['max_count']) * 100)) : 2)
                            <div class="flex h-full min-w-0 flex-1 flex-col justify-end text-center">
                                <span class="mb-2 text-xs font-semibold">{{ $month['count'] }}</span>
                                <div class="mx-auto w-full max-w-8 rounded-t-sm bg-forest dark:bg-[#A3B49A]" style="height: {{ $height }}%" title="{{ $month['label'] }}: {{ $month['count'] }} penyewaan, pendapatan Rp{{ number_format($month['revenue'], 0, ',', '.') }}"></div>
                                <span class="muted mt-2 text-[10px] sm:text-xs">{{ $month['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-7 border-t border-[var(--line)] pt-6">
                        <p class="text-sm font-semibold">Pendapatan per bulan</p>
                        <div class="mt-4 flex h-28 items-end gap-2 sm:gap-3">
                            @foreach($chart['months'] as $month)
                                @php($revenueHeight = $month['revenue'] > 0 ? max(8, round(($month['revenue'] / $chart['max_revenue']) * 100)) : 2)
                                <div class="flex h-full min-w-0 flex-1 flex-col justify-end text-center">
                                    <div class="mx-auto w-full max-w-8 rounded-t-sm bg-fire" style="height: {{ $revenueHeight }}%" title="{{ $month['label'] }}: Rp{{ number_format($month['revenue'], 0, ',', '.') }}"></div>
                                    <span class="muted mt-2 text-[10px] sm:text-xs">{{ $month['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="surface p-5 sm:p-7">
                    <p class="eyebrow">Distribusi status</p>
                    <h2 class="mt-1 font-display text-2xl">Status penyewaan</h2>
                    <div class="mt-6 space-y-4">
                        @forelse($chart['status_counts'] as $item)
                            @php($statusLabel = ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rented' => 'Sedang disewa', 'returned' => 'Dikembalikan', 'cancelled' => 'Dibatalkan', 'rejected' => 'Ditolak'][$item['status']] ?? $item['status'])
                            <div>
                                <div class="flex items-center justify-between gap-3 text-sm"><span>{{ $statusLabel }}</span><strong>{{ $item['count'] }}</strong></div>
                                <div class="mt-2 h-2 rounded-full bg-[var(--soft)]"><div class="h-2 rounded-full bg-fire" style="width: {{ $chart['status_counts'] ? max(4, round(($item['count'] / collect($chart['status_counts'])->sum('count')) * 100)) : 0 }}%"></div></div>
                            </div>
                        @empty
                            <p class="muted text-sm">Belum ada data status.</p>
                        @endforelse
                    </div>
                </div>
            </section>
        @endif
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3"><h2 class="font-display text-2xl">Penyewaan terbaru</h2><a href="{{ route('rentals.index') }}" class="text-link text-sm">Lihat daftar penyewaan</a></div>
        <x-table :columns="['Kode sewa', 'Penyewa', 'Jadwal', 'Total', 'Status']" caption="Penyewaan terbaru">
            @forelse ($recentRentals as $rental)
                <tr><th scope="row" class="px-4 py-5 font-semibold sm:px-6">{{ $rental->code }}</th><td class="px-4 py-5 sm:px-6">{{ $rental->user->name }}</td><td class="px-4 py-5 text-xs sm:px-6">{{ $rental->start_date->format('d M Y') }} – {{ $rental->end_date->format('d M Y') }}</td><td class="px-4 py-5 sm:px-6">Rp{{ number_format($rental->total_price, 0, ',', '.') }}</td><td class="px-4 py-5 sm:px-6"><x-status-badge :status="$rental->status" /></td></tr>
            @empty
                <tr><td colspan="5" class="px-6 py-10 text-center"><p class="font-display text-xl">Belum ada perjalanan tercatat.</p><p class="muted mt-2">Penyewaan baru akan muncul di sini.</p></td></tr>
            @endforelse
        </x-table>
    </div>
</x-app-layout>
