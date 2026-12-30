@php($columnValueKeys = $columnValueKeys ?? [])
<x-app-layout>
    <x-slot name="title">{{ $title }}</x-slot>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div><p class="eyebrow">Ruang pengelolaan</p><h1 class="section-title">{{ $title }}</h1><p class="muted mt-2">{{ $description }}</p></div>
            <button type="button" class="btn-primary" x-data x-on:click="$dispatch('open-modal', 'create')">Tambah {{ strtolower($resourceLabel) }}</button>
        </div>
    </x-slot>
    <div class="page-shell py-8 sm:py-10">
        <form method="GET" action="{{ route($resource.'.index') }}" class="mb-6 flex flex-wrap gap-3">
            <label for="manage-search" class="sr-only">Cari {{ strtolower($resourceLabel) }}</label>
            <input id="manage-search" type="search" name="q" value="{{ request('q') }}" maxlength="120" placeholder="Cari {{ strtolower($resourceLabel) }}…" class="form-input min-w-0 flex-1 sm:max-w-sm">
            <button class="btn-secondary">Cari</button>
            @if(request()->filled('q'))<a class="btn-secondary" href="{{ route($resource.'.index') }}">Reset</a>@endif
        </form>
        <x-table :columns="array_merge($columns, ['actions' => 'Tindakan'])" :hidden-columns="$responsiveHiddenColumns" :paginator="$records" :caption="'Daftar '.$resourceLabel">
            @forelse($records as $record)
                @php($recordTitle = data_get($record, $recordTitleKey) ?? $resourceLabel)
                @php($detailTitle = data_get($record, $detailTitleKey) ?? $recordTitle)
                <tr class="border-b border-stone-200/70 dark:border-stone-700">
                    @foreach($columns as $attribute => $label)
                        @php($value = data_get($record, $columnValueKeys[$attribute] ?? $attribute))
                        <td class="px-4 py-4 {{ $loop->first ? 'font-semibold' : '' }} {{ in_array($attribute, $responsiveHiddenColumns, true) ? 'hidden md:table-cell' : '' }}">
                            @if(($columnFormats[$attribute] ?? null) === 'image' && $value)
                                <img src="{{ $value }}" alt="{{ $recordTitle }}" class="h-14 w-20 rounded-md object-cover" loading="lazy">
                            @elseif(($columnFormats[$attribute] ?? null) === 'currency' && $value !== null)
                                Rp{{ number_format((float) $value, 0, ',', '.') }}
                            @elseif(($columnFormats[$attribute] ?? null) === 'number' && $value !== null)
                                {{ number_format((float) $value, 0, ',', '.') }}
                            @elseif(($columnFormats[$attribute] ?? null) === 'date' && $value)
                                {{ \Illuminate\Support\Carbon::parse($value)->format('d-m-Y') }}
                            @elseif(($columnFormats[$attribute] ?? null) === 'badge' && $value)
                                <x-status-badge :status="$value" />
                            @else
                                {{ $value ?? 'Belum diisi' }}
                            @endif
                        </td>
                    @endforeach
                    <td class="px-4 py-3"><div class="flex flex-wrap gap-2" x-data>
                        <button type="button" class="btn-secondary" aria-label="Detail {{ strtolower($resourceLabel) }}: {{ $recordTitle }}" x-on:click="$dispatch('open-modal', 'read-{{ $record->id }}')">Detail</button>
                        <button type="button" class="btn-secondary" aria-label="Edit {{ strtolower($resourceLabel) }}: {{ $recordTitle }}" x-on:click="$dispatch('open-modal', 'edit-{{ $record->id }}')">Edit</button>
                        <button type="button" class="btn-danger" aria-label="Hapus {{ strtolower($resourceLabel) }}: {{ $recordTitle }}" x-on:click="$dispatch('open-modal', 'delete-{{ $record->id }}')">Hapus</button>
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="{{ count($columns) + 1 }}" class="px-6 py-14 text-center"><h2 class="font-serif text-2xl">Belum ada yang masuk daftar.</h2><p class="muted mt-2">{{ request()->filled('q') ? 'Coba kata kunci lain atau reset pencarian.' : 'Mulai dengan tombol tambah di atas.' }}</p></td></tr>
            @endforelse
        </x-table>
    </div>
    <x-modal name="create" :show="old('_modal') === 'create'" title="Tambah {{ strtolower($resourceLabel) }}" focusable>
        @include('manage.form', ['record' => null, 'context' => 'create'])
    </x-modal>
    @foreach($records as $record)
        @php($recordTitle = data_get($record, $recordTitleKey) ?? $resourceLabel)
        @php($detailTitle = data_get($record, $detailTitleKey) ?? $recordTitle)
        <x-modal name="edit-{{ $record->id }}" :show="old('_modal') === 'edit-'.$record->id" title="Edit {{ strtolower($resourceLabel) }}" focusable>
            @include('manage.form', ['record' => $record, 'context' => 'edit-'.$record->id])
        </x-modal>
        <x-modal name="read-{{ $record->id }}" title="Detail {{ strtolower($resourceLabel) }}: {{ $detailTitle }}" focusable>
            <div class="p-5 sm:p-7"><div class="mb-6 flex items-center justify-between gap-4"><h2 class="section-title text-2xl">{{ $detailTitle }}</h2><button type="button" class="btn-secondary" aria-label="Tutup detail {{ strtolower($resourceLabel) }}: {{ $detailTitle }}" x-on:click="$dispatch('close')">Tutup</button></div>
                @if($detailImageKey && data_get($record, $detailImageKey))
                    <img src="{{ data_get($record, $detailImageKey) }}" alt="{{ $recordTitle }}" class="mb-6 aspect-video w-full rounded-md object-cover">
                @endif
                <dl class="grid gap-4 sm:grid-cols-2">
                    @foreach($fields as $field)
                        @if(!in_array($field['type'] ?? 'text', ['password', 'file']))
                            @php($value = data_get($record, $field['name']))
                            <div class="min-w-0"><dt class="muted text-sm">{{ $field['label'] }}</dt><dd class="mt-1 break-words font-medium">
                                @if(($field['format'] ?? null) === 'currency' && $value !== null)
                                    Rp{{ number_format((float) $value, 0, ',', '.') }}
                                @elseif(($field['format'] ?? null) === 'number' && $value !== null)
                                    {{ number_format((float) $value, 0, ',', '.') }}
                                @else
                                    {{ ($field['options'] ?? [])[$value] ?? $value ?? 'Belum diisi' }}
                                @endif
                            </dd></div>
                        @endif
                    @endforeach
                </dl>
            </div>
        </x-modal>
        <x-delete-modal name="delete-{{ $record->id }}" :action="route($resource.'.destroy', $record)" :title="'Hapus '.$recordTitle.'?'" description="{{ $deleteDescription }}" />
    @endforeach
</x-app-layout>
