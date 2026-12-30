<form method="POST" action="{{ route('rentals.return', $record) }}" enctype="multipart/form-data" class="p-5 sm:p-7">
    @csrf
    <input type="hidden" name="_modal" value="return-{{ $record->id }}">
    <div class="mb-6 flex items-start justify-between gap-4">
        <div>
            <p class="eyebrow">Pemeriksaan kembali</p>
            <h2 class="section-title text-2xl">{{ $record->code }}</h2>
            <p class="muted mt-2 text-sm">Tanggal kembali: {{ $record->end_date->format('d M Y') }}</p>
        </div>
        <button class="btn-secondary" type="button" x-on:click="$dispatch('close')">Tutup</button>
    </div>
    @if ($errors->any() && old('_modal') === 'return-'.$record->id)
        <div role="alert" class="mb-5 rounded-md bg-red-50 p-4 text-sm text-red-800 dark:bg-red-950 dark:text-red-200">
            <p>Pengembalian belum tersimpan. Periksa isian berikut.</p>
            <ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <p class="muted mb-5 rounded-md bg-[var(--soft)] p-4 text-sm">Denda terlambat dihitung otomatis: harga per hari pada pesanan × jumlah unit × hari kalender setelah tanggal kembali.</p>
    <div class="grid gap-5">
        <x-field :id="'return-'.$record->id.'-notes'" name="condition_notes" label="Catatan kondisi barang" type="textarea" :value="old('_modal') === 'return-'.$record->id ? old('condition_notes') : ''" required />
        <x-field :id="'return-'.$record->id.'-damage-fee'" name="damage_fee" label="Biaya kerusakan (Rp)" type="number" min="0" max="9999999999.99" step="0.01" :value="old('_modal') === 'return-'.$record->id ? old('damage_fee', 0) : 0" hint="Isi 0 jika tidak ada biaya kerusakan." />
        <x-field :id="'return-'.$record->id.'-photo'" name="condition_photo" label="Foto kondisi (opsional)" type="file" accept="image/jpeg,image/png,image/webp" hint="JPG, PNG, atau WebP, maksimal 4 MB." />
    </div>
    <div class="mt-7 flex flex-wrap justify-end gap-3 border-t border-stone-200 pt-5 dark:border-stone-700">
        <button class="btn-secondary" type="button" x-on:click="$dispatch('close')">Batal</button>
        <button class="btn-primary" type="submit">Simpan pemeriksaan</button>
    </div>
</form>
