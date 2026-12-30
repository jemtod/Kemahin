<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveRoleRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['q' => ['nullable', 'string', 'max:255']]);
        $search = $request->string('q')->trim()->toString();

        return view('roles.index', [
            'roles' => Role::with('permissions')
                ->where('guard_name', 'web')
                ->when($search !== '', fn ($query) => $query->where('name', 'like', '%'.$search.'%'))
                ->orderBy('name')
                ->paginate(10)
                ->withQueryString(),
            'permissions' => Permission::where('guard_name', 'web')->orderBy('name')->get(),
        ]);
    }

    public function store(SaveRoleRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $role = Role::create(['name' => $request->validated('name'), 'guard_name' => 'web']);
            $role->syncPermissions($request->validated('permissions', []));
        });

        return to_route('roles.index')->with('success', 'Role berhasil ditambahkan.');
    }

    public function update(SaveRoleRequest $request, Role $role): RedirectResponse
    {
        DB::transaction(function () use ($request, $role): void {
            $lockedRole = Role::whereKey($role->id)->lockForUpdate()->firstOrFail();
            $lockedRole->syncPermissions($request->validated('permissions', []));
        });

        return to_route('roles.index')->with('success', 'Hak akses role berhasil diperbarui.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        if ($role->name === 'superadmin') {
            return back()->with('error', 'Role superadmin tidak dapat dihapus.');
        }

        if ($role->users()->exists()) {
            return back()->with('error', 'Role yang masih dipakai pengguna tidak dapat dihapus.');
        }

        $role->delete();

        return to_route('roles.index')->with('success', 'Role berhasil dihapus.');
    }
}
