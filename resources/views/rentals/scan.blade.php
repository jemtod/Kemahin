<x-app-layout>
    <x-slot name="title">Pindai QR penyewaan</x-slot>
    <x-slot name="header">
        <p class="eyebrow mb-2">Staf gudang</p>
        <h1 class="section-title">Pindai QR penyewaan</h1>
        <p class="muted mt-2">Pindai kode QR atau masukkan kode penyewaan secara manual.</p>
    </x-slot>
    <div class="page-shell py-8 sm:py-10">
        <section class="surface mx-auto max-w-3xl p-5 sm:p-7" x-data="qrScanner()" x-on:beforeunload.window="stopCamera()" x-on:destroy="stopCamera()">
            <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_auto]">
                <div>
                    <h2 class="font-display text-2xl">Kamera QR</h2>
                    <p class="muted mt-2 text-sm">Arahkan QR penyewaan ke kamera. Browser akan meminta izin kamera.</p>
                    <div class="mt-4 overflow-hidden rounded-md border border-[var(--line)] bg-black">
                        <video x-ref="video" muted playsinline class="aspect-video w-full object-cover"></video>
                    </div>
                    <p x-cloak x-show="cameraError" role="alert" class="mt-3 text-sm text-red-800 dark:text-red-200" x-text="cameraError"></p>
                    <button type="button" class="btn-primary mt-4 disabled:cursor-not-allowed disabled:opacity-60" x-on:click="startCamera()" x-bind:disabled="cameraStarting || cameraActive" x-bind:aria-busy="cameraStarting">Buka kamera</button>
                    <button type="button" class="btn-secondary mt-4" x-cloak x-show="cameraStarting || cameraActive" x-on:click="stopCamera()">Matikan kamera</button>
                </div>
                <div class="border-t border-[var(--line)] pt-5 lg:border-l lg:border-t-0 lg:pl-6 lg:pt-0">
                    <h2 class="font-display text-xl">Input manual</h2>
                    <form x-ref="scanForm" method="POST" action="{{ route('rentals.scan.resolve') }}" class="mt-4 space-y-4">
                        @csrf
                        <x-field name="code" label="Kode penyewaan" :value="$scannedCode ?? old('code')" required autocomplete="off" x-model="code" />
                        <button type="submit" class="btn-primary w-full">Cari penyewaan</button>
                    </form>
                    <p class="muted mt-3 text-xs">Kode biasanya berbentuk KMI-YYYYMMDD-XXXXXXXX.</p>
                </div>
            </div>
        </section>

        @isset($rental)
            <section class="surface mx-auto mt-6 max-w-3xl p-5 sm:p-7" aria-labelledby="scanned-rental-heading">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div><p class="eyebrow">Hasil pemindaian</p><h2 id="scanned-rental-heading" class="mt-1 font-display text-2xl">{{ $rental->code }}</h2><p class="muted mt-1">{{ $rental->user->name }} · {{ $rental->start_date->format('d M Y') }} s.d. {{ $rental->end_date->format('d M Y') }}</p></div>
                    <x-status-badge :status="$rental->status" />
                </div>
                <div class="mt-6 grid gap-4 border-y border-[var(--line)] py-5 sm:grid-cols-2">
                    <div><p class="muted text-sm">Barang</p><ul class="mt-2 space-y-1 text-sm">@foreach($rental->items as $item)<li>{{ $item->pivot->qty }} × {{ $item->name }}</li>@endforeach</ul></div>
                    <div><p class="muted text-sm">Total sewa</p><p class="mt-2 font-semibold">Rp{{ number_format($rental->total_price, 0, ',', '.') }}</p><p class="muted mt-2 text-sm">Pembayaran: {{ $rental->payment?->status ?? 'belum dicatat' }}</p></div>
                </div>
                @if($rental->status === 'approved' && auth()->user()->can('handover_items'))
                    <form method="POST" action="{{ route('rentals.handover', $rental) }}" class="mt-6">
                        @csrf
                        <button type="submit" class="btn-primary">Serahkan barang & tandai sedang disewa</button>
                    </form>
                @endif
                @if($rental->status === 'rented' && auth()->user()->can('process_returns'))
                    <div class="mt-6">
                        @include('rentals.return-form', ['record' => $rental])
                    </div>
                @endif
                @if($rental->status === 'returned')
                    <p class="mt-6 rounded-md bg-[var(--soft)] p-4 text-sm">Penyewaan sudah dikembalikan dan diperiksa.</p>
                @endif
            </section>
        @endisset
    </div>
</x-app-layout>
