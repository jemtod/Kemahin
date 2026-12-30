@php
    $hasOldInput = old('_modal') === $context;
    $selectedRental = $hasOldInput ? old('rental_id') : ($record?->rental_id ?? request('rental'));
    $rentalOptions = $rentals->mapWithKeys(function ($rental): array {
        $fine = (float) $rental->returnRecord->fine_amount;
        $damage = (float) $rental->returnRecord->damage_fee;

        return [$rental->id => $rental->code.' · '.$rental->user->name.' · denda Rp'.number_format($fine, 0, ',', '.').' · kerusakan Rp'.number_format($damage, 0, ',', '.')];
    })->all();
@endphp
<form method="POST" action="{{ $record ? route('fine-payments.update', $record) : route('fine-payments.store') }}" enctype="multipart/form-data" class="p-5 sm:p-7">
    @csrf @if($record) @method('PUT') @endif
    <input type="hidden" name="_modal" value="{{ $context }}">
    <div class="mb-6 flex items-center justify-between gap-4"><h2 class="section-title text-2xl">{{ $record ? 'Perbarui pembayaran tambahan' : 'Catat pembayaran denda/kerusakan' }}</h2><button type="button" class="btn-secondary" x-on:click="$dispatch('close')">Tutup</button></div>
    @if($errors->any() && $hasOldInput)
        <div role="alert" class="mb-5 rounded-md bg-red-50 p-4 text-sm text-red-800 dark:bg-red-950 dark:text-red-200">
            <p>Data belum tersimpan. Periksa isian berikut.</p>
            <ul class="mt-2 list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <div class="space-y-5">
        @if($record)
            <div class="rounded-md border border-[var(--line)] p-4"><p class="font-semibold">{{ $record->rental->code }}</p><p class="muted mt-1">Nominal dihitung dari catatan pengembalian.</p></div>
            <input type="hidden" name="rental_id" value="{{ $record->rental_id }}">
            <input type="hidden" name="type" value="{{ $record->type }}">
        @else
            <x-field :id="$context.'-rental'" name="rental_id" label="Penyewaan" type="select" :options="$rentalOptions" :value="$selectedRental" required />
            <x-field :id="$context.'-type'" name="type" label="Jenis pembayaran" type="select" :options="$types" :value="$hasOldInput ? old('type') : ''" required />
        @endif
        <x-field :id="$context.'-method'" name="method" label="Metode" type="select" :options="$methods" :value="$hasOldInput ? old('method') : ($record?->method ?? 'cash')" required />
        <x-field :id="$context.'-status'" name="status" label="Status" type="select" :options="$statuses" :value="$hasOldInput ? old('status') : ($record?->status ?? 'pending')" required />
        <x-field :id="$context.'-proof'" name="proof_image" label="Bukti pembayaran (opsional)" type="file" accept="image/jpeg,image/png,image/webp" hint="JPG, PNG, atau WebP, maksimal 3 MB." />
        @if($record?->proof_url)<a href="{{ $record->proof_url }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center text-sm underline">Lihat bukti sebelumnya</a>@endif
        <x-field :id="$context.'-reason'" name="reject_reason" label="Alasan penolakan" type="textarea" :value="$hasOldInput ? old('reject_reason') : $record?->reject_reason" hint="Wajib diisi jika status ditolak." />
    </div>
    <div class="mt-7 flex justify-end gap-3 border-t border-[var(--line)] pt-5"><button type="button" class="btn-secondary" x-on:click="$dispatch('close')">Batal</button><button type="submit" class="btn-primary">Simpan pembayaran</button></div>
</form>
