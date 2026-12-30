<x-app-layout>
    <x-slot name="title">Denda & kerusakan</x-slot>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div><p class="eyebrow">Pembayaran tambahan</p><h1 class="section-title">Denda & kerusakan</h1><p class="muted mt-2">Catat pelunasan denda keterlambatan dan biaya kerusakan.</p></div>
            <button type="button" class="btn-primary" x-data x-on:click="$dispatch('open-modal', 'create-fine-payment')">Catat pembayaran</button>
        </div>
    </x-slot>
    <div class="page-shell py-8 sm:py-10">
        <form method="GET" action="{{ route('fine-payments.index') }}" class="mb-6 grid gap-3 sm:flex sm:flex-wrap">
            <label for="fine-payment-search" class="sr-only">Cari kode penyewaan</label>
            <input id="fine-payment-search" name="q" type="search" value="{{ request('q') }}" maxlength="120" class="form-input sm:max-w-xs" placeholder="Cari kode penyewaan…">
            <label for="fine-payment-status" class="sr-only">Status pembayaran</label>
            <select id="fine-payment-status" name="status" class="form-input sm:max-w-xs"><option value="">Semua status</option>@foreach($statuses as $value => $label)<option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>@endforeach</select>
            <button class="btn-secondary">Terapkan</button>
            @if(request()->hasAny(['q','status']))<a href="{{ route('fine-payments.index') }}" class="btn-secondary">Reset</a>@endif
        </form>
        <x-table :columns="['rental'=>'Penyewaan','type'=>'Jenis','amount'=>'Nominal','method'=>'Metode','status'=>'Status','actions'=>'Tindakan']" :paginator="$records" caption="Pembayaran denda dan kerusakan">
            @forelse($records as $record)
                <tr class="border-b border-[var(--line)]">
                    <td class="px-4 py-4"><span class="font-semibold">{{ $record->rental->code }}</span><span class="muted mt-1 block text-xs">{{ $record->rental->user->name }}</span></td>
                    <td class="px-4 py-4">{{ $types[$record->type] }}</td>
                    <td class="px-4 py-4 font-semibold whitespace-nowrap">Rp{{ number_format($record->amount, 0, ',', '.') }}</td>
                    <td class="px-4 py-4">{{ $methods[$record->method] ?? $record->method }}</td>
                    <td class="px-4 py-4"><x-status-badge :status="$record->status" /></td>
                    <td class="px-4 py-3"><div class="flex flex-wrap gap-2" x-data>
                        @if($record->status !== 'verified')
                            <button type="button" class="btn-secondary" x-on:click="$dispatch('open-modal', 'edit-fine-payment-{{ $record->id }}')">Edit</button>
                            <button type="button" class="btn-danger" x-on:click="$dispatch('open-modal', 'delete-fine-payment-{{ $record->id }}')">Hapus</button>
                        @endif
                        @if($record->proof_url)<a href="{{ $record->proof_url }}" target="_blank" rel="noopener" class="btn-secondary">Bukti</a>@endif
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-6 py-14 text-center"><p class="font-display text-xl">Belum ada pembayaran tambahan.</p><p class="muted mt-2">Catat pelunasan denda atau kerusakan dari penyewaan yang sudah dikembalikan.</p></td></tr>
            @endforelse
        </x-table>
    </div>

    <x-modal name="create-fine-payment" :show="old('_modal') === 'create-fine-payment'" title="Catat pembayaran denda/kerusakan" maxWidth="2xl">
        @include('fine-payments.form', ['record' => null, 'context' => 'create-fine-payment'])
    </x-modal>
    @foreach($records as $record)
        @if($record->status !== 'verified')
            <x-modal name="edit-fine-payment-{{ $record->id }}" :show="old('_modal') === 'edit-fine-payment-'.$record->id" title="Perbarui pembayaran tambahan" maxWidth="2xl">
                @include('fine-payments.form', ['record' => $record, 'context' => 'edit-fine-payment-'.$record->id])
            </x-modal>
            <x-delete-modal name="delete-fine-payment-{{ $record->id }}" :action="route('fine-payments.destroy', $record)" title="Hapus pembayaran tambahan?" description="Catatan pembayaran yang belum terverifikasi akan dihapus." />
        @endif
    @endforeach
</x-app-layout>
