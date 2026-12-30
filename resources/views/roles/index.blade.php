<x-app-layout>
    <x-slot name="title">Kelola role</x-slot>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div><p class="eyebrow">Hak akses aplikasi</p><h1 class="section-title">Kelola role</h1><p class="muted mt-2">Atur permission yang tersedia untuk tiap role.</p></div>
            <button type="button" class="btn-primary" x-data x-on:click="$dispatch('open-modal', 'create-role')">Tambah role</button>
        </div>
    </x-slot>
    <div class="page-shell py-8 sm:py-10">
        <form method="GET" action="{{ route('roles.index') }}" class="mb-6 flex flex-wrap gap-3">
            <label for="role-search" class="sr-only">Cari role</label>
            <input id="role-search" name="q" type="search" value="{{ request('q') }}" maxlength="120" class="form-input min-w-0 flex-1 sm:max-w-sm" placeholder="Cari nama role…">
            <button class="btn-secondary">Cari</button>
            @if(request()->filled('q'))<a class="btn-secondary" href="{{ route('roles.index') }}">Reset</a>@endif
        </form>

        <div class="grid gap-5">
            @forelse($roles as $role)
                <article class="surface p-5 sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div><h2 class="font-display text-2xl">{{ $role->name }}</h2><p class="muted mt-1 text-sm">{{ $role->permissions->count() }} permission aktif</p></div>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" class="btn-secondary" x-data x-on:click="$dispatch('open-modal', 'edit-role-{{ $role->id }}')">Edit permission</button>
                            @if($role->name !== 'superadmin')
                                <button type="button" class="btn-danger" x-data x-on:click="$dispatch('open-modal', 'delete-role-{{ $role->id }}')">Hapus</button>
                            @endif
                        </div>
                    </div>
                    <div class="mt-5 flex flex-wrap gap-2">
                        @forelse($role->permissions as $permission)
                            <span class="rounded-sm border border-[var(--line)] bg-[var(--soft)] px-2 py-1 text-xs">{{ $permission->name }}</span>
                        @empty
                            <span class="muted text-sm">Belum ada permission.</span>
                        @endforelse
                    </div>
                </article>
            @empty
                <div class="surface p-8 text-center"><p class="muted">Belum ada role yang cocok.</p></div>
            @endforelse
        </div>
        <div class="mt-6">{{ $roles->links() }}</div>
    </div>

    <x-modal name="create-role" :show="old('_modal') === 'create-role'" title="Tambah role" maxWidth="3xl">
        <form method="POST" action="{{ route('roles.store') }}" class="p-5 sm:p-7">
            @csrf
            <input type="hidden" name="_modal" value="create-role">
            <h2 class="section-title text-2xl">Tambah role</h2>
            <div class="mt-5">
                <x-field name="name" label="Nama role" :value="old('_modal') === 'create-role' ? old('name') : ''" required hint="Gunakan huruf kecil, angka, tanda hubung, atau garis bawah." />
            </div>
            @include('roles.permission-fields', ['context' => 'create-role', 'selected' => old('_modal') === 'create-role' ? old('permissions', []) : []])
            <div class="mt-7 flex justify-end gap-3"><button type="button" class="btn-secondary" x-on:click="$dispatch('close')">Batal</button><button type="submit" class="btn-primary">Simpan role</button></div>
        </form>
    </x-modal>

    @foreach($roles as $role)
        <x-modal name="edit-role-{{ $role->id }}" :show="old('_modal') === 'edit-role-'.$role->id" title="Edit role {{ $role->name }}" maxWidth="3xl">
            <form method="POST" action="{{ route('roles.update', $role) }}" class="p-5 sm:p-7">
                @csrf @method('PUT')
                <input type="hidden" name="_modal" value="edit-role-{{ $role->id }}">
                <input type="hidden" name="name" value="{{ $role->name }}">
                <h2 class="section-title text-2xl">Edit {{ $role->name }}</h2>
                @include('roles.permission-fields', ['context' => 'edit-role-'.$role->id, 'selected' => old('_modal') === 'edit-role-'.$role->id ? old('permissions', []) : $role->permissions->pluck('name')->all()])
                <div class="mt-7 flex justify-end gap-3"><button type="button" class="btn-secondary" x-on:click="$dispatch('close')">Batal</button><button type="submit" class="btn-primary">Simpan permission</button></div>
            </form>
        </x-modal>
        @if($role->name !== 'superadmin')
            <x-delete-modal name="delete-role-{{ $role->id }}" :action="route('roles.destroy', $role)" :title="'Hapus role '.$role->name.'?'" description="Role yang masih dipakai pengguna tidak dapat dihapus." />
        @endif
    @endforeach
</x-app-layout>
