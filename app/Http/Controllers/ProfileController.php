<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\FinePayment;
use App\Models\Payment;
use App\Models\ReturnRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        if ($user->rentals()->exists() || ReturnRecord::where('checked_by', $user->id)->exists() || Payment::where('verified_by', $user->id)->exists() || FinePayment::where('verified_by', $user->id)->exists()) {
            return back()->with('error', 'Akunmu masih punya catatan transaksi. Hubungi admin untuk mengurusnya.');
        }

        $deleted = DB::transaction(function () use ($user): bool {
            $superadmins = User::whereHas('roles', fn (Builder $query): Builder => $query->where('name', 'superadmin')->where('guard_name', 'web'))
                ->orderBy('id')->lockForUpdate()->get();
            $lockedUser = User::lockForUpdate()->findOrFail($user->id);

            if ($superadmins->contains(fn (User $superadmin): bool => $superadmin->is($lockedUser)) && $superadmins->count() <= 1) {
                return false;
            }

            if ($lockedUser->rentals()->exists() || ReturnRecord::where('checked_by', $lockedUser->id)->exists() || Payment::where('verified_by', $lockedUser->id)->exists() || FinePayment::where('verified_by', $lockedUser->id)->exists()) {
                return false;
            }

            $lockedUser->delete();

            return true;
        });

        if (! $deleted && $user->roles()->where('name', 'superadmin')->where('guard_name', 'web')->exists() && User::role('superadmin')->count() <= 1) {
            return back()->with('error', 'Kamu adalah superadmin terakhir. Tambahkan superadmin lain sebelum menutup akun.');
        }

        if (! $deleted) {
            return back()->with('error', 'Akunmu masih punya catatan transaksi. Hubungi admin untuk mengurusnya.');
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
