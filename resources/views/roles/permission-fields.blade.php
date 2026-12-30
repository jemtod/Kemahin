@php($selected = is_array($selected) ? $selected : [])
<fieldset class="mt-6">
    <legend class="font-semibold">Permission</legend>
    <p class="muted mt-1 text-sm">Centang hak akses yang boleh digunakan role ini.</p>
    @if($errors->any() && old('_modal') === $context)
        <div role="alert" class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-800 dark:bg-red-950 dark:text-red-200">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif
    <div class="mt-4 grid gap-3 sm:grid-cols-2">
        @foreach($permissions as $permission)
            <label class="flex min-h-11 items-center gap-3 rounded-md border border-[var(--line)] px-3 py-2 text-sm">
                <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" @checked(in_array($permission->name, $selected, true)) class="size-5 rounded-sm border-[var(--line)] text-forest focus:ring-forest">
                <span>{{ $permission->name }}</span>
            </label>
        @endforeach
    </div>
</fieldset>
