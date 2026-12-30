<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveUserRequest;
use App\Models\FinePayment;
use App\Models\Payment;
use App\Models\ReturnRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['q' => ['nullable', 'string', 'max:255']]);
        $search = $request->string('q')->trim()->toString();
        $users = User::with('roles')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('username', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->latest('id')->paginate(10)->withQueryString();

        $users->getCollection()->each(function (User $user): void {
            $user->setAttribute('role', $user->roles->first()?->name);
        });

        return view('manage.index', [
            'resource' => 'users',
            'resourceLabel' => 'pengguna',
            'title' => 'Kelola pengguna',
            'description' => 'Atur akun dan hak akses tim serta penyewa KemahIn.',
            'recordTitleKey' => 'name',
            'detailTitleKey' => 'name',
            'detailImageKey' => null,
            'deleteDescription' => 'Akun yang sedang digunakan dan pengguna yang masih tercatat dalam transaksi tidak dapat dihapus.',
            'columnFormats' => ['role' => 'badge'],
            'responsiveHiddenColumns' => ['username', 'phone'],
            'records' => $users,
            'columns' => ['name' => 'Nama', 'username' => 'Username', 'email' => 'Email', 'phone' => 'Telepon', 'role' => 'Role'],
            'fields' => [
                ['name' => 'name', 'label' => 'Nama lengkap', 'type' => 'text', 'required' => true],
                ['name' => 'username', 'label' => 'Username', 'type' => 'text', 'required' => true],
                ['name' => 'email', 'label' => 'Alamat email', 'type' => 'email', 'required' => true],
                ['name' => 'phone', 'label' => 'Nomor telepon', 'type' => 'text', 'required' => true],
                ['name' => 'password', 'label' => 'Kata sandi', 'type' => 'password', 'required' => true, 'help' => 'Minimal 8 karakter. Kosongkan saat mengubah untuk mempertahankan kata sandi.'],
                ['name' => 'role', 'label' => 'Role', 'type' => 'select', 'required' => true, 'options' => Role::where('guard_name', 'web')->orderBy('name')->pluck('name', 'name')->all()],
            ],
        ]);
    }

    public function store(SaveUserRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('role');

        DB::transaction(function () use ($data, $request): void {
            $user = User::create($data);
            $user->syncRoles([$request->validated('role')]);
        });

        return to_route('users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function update(SaveUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->safe()->except('role');

        if (! $request->filled('password')) {
            unset($data['password']);
        }

        DB::transaction(function () use ($data, $request, $user): void {
            $superadmins = User::role('superadmin')->orderBy('id')->lockForUpdate()->get();
            $lockedUser = User::lockForUpdate()->findOrFail($user->id);

            if ($lockedUser->hasRole('superadmin') && $request->validated('role') !== 'superadmin' && $superadmins->count() <= 1) {
                throw ValidationException::withMessages(['role' => 'Superadmin terakhir tidak dapat diturunkan.']);
            }

            $lockedUser->fill($data);

            if ($lockedUser->isDirty('email')) {
                $lockedUser->email_verified_at = null;
            }

            $lockedUser->save();
            $lockedUser->syncRoles([$request->validated('role')]);
        });

        return to_route('users.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        if ($user->rentals()->exists() || ReturnRecord::where('checked_by', $user->id)->exists() || Payment::where('verified_by', $user->id)->exists() || FinePayment::where('verified_by', $user->id)->exists()) {
            return back()->with('error', 'Pengguna masih tercatat dalam transaksi dan tidak dapat dihapus.');
        }

        $wasDeleted = DB::transaction(function () use ($user): bool {
            $superadmins = User::role('superadmin')->orderBy('id')->lockForUpdate()->get();
            $lockedUser = User::lockForUpdate()->findOrFail($user->id);

            if ($lockedUser->hasRole('superadmin') && $superadmins->count() <= 1) {
                return false;
            }

            if ($lockedUser->rentals()->exists() || ReturnRecord::where('checked_by', $lockedUser->id)->exists() || Payment::where('verified_by', $lockedUser->id)->exists() || FinePayment::where('verified_by', $lockedUser->id)->exists()) {
                return false;
            }

            $lockedUser->delete();

            return true;
        });

        if (! $wasDeleted) {
            return back()->with('error', $user->hasRole('superadmin') && User::role('superadmin')->count() <= 1
                ? 'Superadmin terakhir tidak dapat dihapus.'
                : 'Pengguna masih tercatat dalam transaksi dan tidak dapat dihapus.');
        }

        return to_route('users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
