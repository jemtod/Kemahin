<x-app-layout>
    <x-slot name="title">{{ $item->name }}</x-slot>
    <div class="page-shell py-7 sm:py-10" x-data="availabilityCalendar(@js(route('catalog.availability', $item)), @js(request('start_date') ? \Illuminate\Support\Carbon::parse(request('start_date'))->format('Y-m') : now()->format('Y-m')), @js(route('rentals.index', ['item' => $item->id])), @js(request('start_date', '')), @js(request('end_date', ''))) ">
        <nav aria-label="Jejak halaman" class="muted mb-6 flex flex-wrap items-center gap-2 text-sm"><a href="{{ route('catalog.index') }}" class="text-link">Katalog</a><span aria-hidden="true">/</span><a href="{{ route('catalog.index', ['category' => $item->category->slug]) }}" class="text-link">{{ $item->category->name }}</a></nav>
        <div class="grid gap-8 lg:grid-cols-2 lg:gap-14">
            <figure>
                <img src="{{ $item->image_url }}" alt="{{ $item->name }}" width="900" height="750" fetchpriority="high" class="aspect-[6/5] w-full rounded-md border border-[var(--line)] object-cover">
                @unless ($item->has_product_photo) <figcaption class="muted mt-3 text-xs">Foto ilustrasi perlengkapan outdoor. Foto barang akan tampil setelah diunggah staf gudang.</figcaption> @endunless
            </figure>
            <section>
                <p class="eyebrow">{{ $item->category->name }} / {{ $item->brand }}</p>
                <h1 class="mt-3 font-display text-3xl leading-tight sm:text-4xl">{{ $item->name }}</h1>
                <p class="mt-5"><span class="text-3xl font-bold">Rp{{ number_format($item->daily_price, 0, ',', '.') }}</span><span class="muted text-sm"> / hari</span></p>
                <p class="mt-2 text-sm">
                    @if ($item->reviews_count > 0)
                        <span class="font-semibold text-earth dark:text-[#A3B49A]">★ {{ number_format((float) $item->reviews_avg_rating, 1) }}</span>
                        <span class="muted">dari {{ $item->reviews_count }} ulasan</span>
                    @else
                        <span class="muted">Belum ada ulasan</span>
                    @endif
                </p>
                <div class="mt-5 flex flex-wrap items-center gap-3"><x-status-badge :status="$item->available_stock > 0 ? 'available' : 'unavailable'" /><span class="muted text-sm">Sisa {{ $item->available_stock }} unit {{ $hasAvailabilityRange ? 'untuk '.request('start_date').' sampai '.request('end_date') : 'hari ini' }}</span></div>
                <p class="muted mt-6 whitespace-pre-line leading-relaxed">{{ $item->description }}</p>
                <dl class="mt-6 grid grid-cols-2 gap-4 border-y border-[var(--line)] py-5 text-sm"><div><dt class="muted">Kondisi barang</dt><dd class="mt-1 font-semibold">{{ $item->condition }}</dd></div><div><dt class="muted">Merek</dt><dd class="mt-1 font-semibold">{{ $item->brand }}</dd></div></dl>
                @if ($item->capacity || $item->weight || $item->dimensions)
                    <dl class="mt-5 grid grid-cols-2 gap-x-4 gap-y-3 text-sm">
                        @if ($item->capacity)<div><dt class="muted">Kapasitas</dt><dd class="mt-1 font-semibold">{{ $item->capacity }}</dd></div>@endif
                        @if ($item->weight)<div><dt class="muted">Berat</dt><dd class="mt-1 font-semibold">{{ $item->weight }}</dd></div>@endif
                        @if ($item->dimensions)<div><dt class="muted">Dimensi</dt><dd class="mt-1 font-semibold">{{ $item->dimensions }}</dd></div>@endif
                    </dl>
                @endif
                <p class="muted mt-5 text-sm leading-relaxed">Pilih tanggal dan jumlah di halaman penyewaan. Stok akan dicek lagi sesuai jadwal perjalananmu.</p>
                @auth
                    @if (auth()->user()->can('create_rentals'))
                        <a href="{{ route('rentals.index', array_merge(['item' => $item->id], request()->only(['start_date', 'end_date']))) }}" class="btn-primary mt-6 w-full sm:w-auto">Sewa barang ini</a>
                    @else
                        <a href="{{ route('rentals.index') }}" class="btn-primary mt-6">Lihat penyewaan</a>
                    @endif
                @else
                    <div class="mt-6 flex flex-wrap gap-3"><a href="{{ route('login') }}" class="btn-primary">Masuk untuk sewa</a><a href="{{ route('register') }}" class="btn-secondary">Daftar akun</a></div>
                @endauth
            </section>
        </div>
        <section class="surface mt-10 p-4 sm:p-6" aria-labelledby="availability-heading">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="eyebrow">Jadwal perlengkapan</p>
                    <h2 id="availability-heading" class="mt-1 font-display text-2xl">Ketersediaan per tanggal</h2>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" class="btn-secondary min-h-11 border-[var(--muted)] px-3 disabled:cursor-not-allowed disabled:opacity-60" aria-label="Lihat bulan sebelumnya" x-on:click="changeMonth(-1)" x-bind:disabled="isCurrentMonth">
                        <span aria-hidden="true">&lsaquo;</span>
                    </button>
                    <p class="min-w-32 text-center font-semibold capitalize" aria-live="polite" x-text="monthLabel"></p>
                    <button type="button" class="btn-secondary min-h-11 border-[var(--muted)] px-3" aria-label="Lihat bulan berikutnya" x-on:click="changeMonth(1)">
                        <span aria-hidden="true">&rsaquo;</span>
                    </button>
                </div>
            </div>
            <p class="muted mt-3 text-sm">Pilih tanggal ambil dan kembali. Jumlah unit tersedia terlihat pada tiap tanggal, dan stok akan diperiksa kembali saat penyewaan disimpan.</p>
            <p class="muted mt-3 text-sm" role="status" aria-live="polite" x-text="selectionMessage"></p>
            <p x-cloak x-show="loading" role="status" class="muted mt-5">Memuat ketersediaan...</p>
            <div x-cloak x-show="errorMessage" role="alert" class="mt-5 flex flex-wrap items-center gap-3">
                <p class="text-sm text-red-800 dark:text-red-200" x-text="errorMessage"></p>
                <button type="button" class="btn-secondary min-h-11 border-[var(--muted)]" x-on:click="load()">Coba lagi</button>
            </div>
            <p x-cloak x-show="!loading && !errorMessage && days.length === 0" class="muted mt-5">Tidak ada data ketersediaan untuk bulan ini.</p>
            <div x-cloak x-show="!loading && !errorMessage && days.length > 0" class="mt-5">
                <table class="w-full table-fixed border-separate border-spacing-1 text-center sm:border-spacing-2">
                    <caption class="sr-only">Ketersediaan {{ $item->name }} per tanggal</caption>
                    <thead>
                        <tr>
                            @foreach (['Senin' => 'Sen', 'Selasa' => 'Sel', 'Rabu' => 'Rab', 'Kamis' => 'Kam', 'Jumat' => 'Jum', 'Sabtu' => 'Sab', 'Minggu' => 'Min'] as $weekday => $shortDay)
                                <th scope="col" class="muted py-2 text-xs font-semibold"><span class="sr-only">{{ $weekday }}</span><span aria-hidden="true">{{ $shortDay }}</span></th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(week, weekIndex) in weeks" :key="'week-' + weekIndex">
                            <tr>
                                <template x-for="(day, index) in week" :key="day ? day.date : 'blank-' + weekIndex + '-' + index">
                                    <td class="p-0">
                                        <template x-if="day">
                                            <button type="button" class="min-h-16 w-full rounded-sm border border-[var(--muted)] p-1.5 text-center sm:min-h-20 sm:p-2 disabled:cursor-not-allowed disabled:opacity-60" x-bind:disabled="isPastDate(day.date) || day.available_stock === 0" x-bind:aria-label="day.date + (isPastDate(day.date) ? ', sudah lewat' : day.available_stock === 0 ? ', habis' : ', tersedia ' + day.available_stock + ' unit')" x-bind:aria-pressed="isDateSelected(day.date)" x-bind:class="isDateSelected(day.date) ? 'border-[var(--earth)] bg-[var(--soft)]' : day.available_stock === 0 ? 'bg-[var(--soft)]' : 'bg-[var(--surface)]'" x-on:click="selectDate(day.date)">
                                                <span class="block text-sm font-semibold" x-text="new Date(day.date + 'T00:00:00').getDate()"></span>
                                                <span x-show="isPastDate(day.date)" class="muted mt-1 block text-[10px] sm:text-xs">Lewat</span>
                                                <span x-show="!isPastDate(day.date) && day.available_stock > 0" class="mt-1 block text-[10px] font-semibold text-forest dark:text-[#A3B49A] sm:text-xs" x-text="day.available_stock + ' unit'"></span>
                                                <span x-show="!isPastDate(day.date) && day.available_stock === 0" class="mt-1 block text-[10px] font-semibold text-red-800 dark:text-red-200 sm:text-xs">Habis</span>
                                            </button>
                                        </template>
                                    </td>
                                </template>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            @if (! auth()->check() || auth()->user()->can('create_rentals'))
                <a x-cloak x-show="rentalUrl" x-bind:href="rentalUrl" class="btn-primary mt-5">@auth Lanjutkan sewa tanggal ini @else Masuk untuk sewa tanggal ini @endauth</a>
            @endif
        </section>
        <section class="mt-12 border-t border-[var(--line)] pt-8 sm:mt-16" aria-labelledby="reviews-heading">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="eyebrow mb-2">Cerita dari penyewa</p>
                    <h2 id="reviews-heading" class="font-display text-2xl sm:text-3xl">Ulasan barang</h2>
                </div>
                @if ($item->reviews_count > 0)
                    <p class="muted text-sm">{{ $item->reviews_count }} ulasan · rata-rata {{ number_format((float) $item->reviews_avg_rating, 1) }} dari 5</p>
                @endif
            </div>
            @if ($item->reviews_count > 0)
                <form method="GET" action="{{ route('catalog.show', $item) }}" class="mt-5 flex flex-wrap items-end gap-3">
                    @foreach (request()->only(['start_date', 'end_date']) as $name => $value)
                        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                    @endforeach
                    <label class="text-sm font-semibold" for="review-sort">Urutkan ulasan
                        <select id="review-sort" name="review_sort" class="form-input mt-1 min-h-11">
                            <option value="latest" @selected($reviewSort === 'latest')>Terbaru</option>
                            <option value="rating_high" @selected($reviewSort === 'rating_high')>Rating tertinggi</option>
                            <option value="rating_low" @selected($reviewSort === 'rating_low')>Rating terendah</option>
                        </select>
                    </label>
                    <button type="submit" class="btn-secondary">Terapkan</button>
                </form>
            @endif
            @forelse ($reviews as $review)
                <article class="border-b border-[var(--line)] py-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="font-semibold">{{ $review->rental->user->name }}</h3>
                        <span class="font-semibold text-earth dark:text-[#A3B49A]" aria-label="Rating {{ $review->rating }} dari 5">★ {{ $review->rating }} / 5</span>
                    </div>
                    @if ($review->comment)
                        <p class="muted mt-2 whitespace-pre-line leading-relaxed">{{ $review->comment }}</p>
                    @endif
                    <p class="muted mt-2 text-xs">{{ $review->created_at->format('d M Y') }}</p>
                </article>
            @empty
                <p class="muted mt-5">Belum ada ulasan untuk barang ini.</p>
            @endforelse
            @if ($reviews->hasPages())
                <div class="mt-6">{{ $reviews->links() }}</div>
            @endif
        </section>
    </div>
</x-app-layout>
