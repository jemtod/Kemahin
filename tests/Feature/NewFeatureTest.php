<?php

namespace Tests\Feature;

use App\Models\FinePayment;
use App\Models\Rental;
use App\Models\ReturnRecord;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class NewFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_create_update_and_delete_roles(): void
    {
        $admin = $this->userWithRole('superadmin');

        $this->actingAs($admin)->post(route('roles.store'), [
            'name' => 'inventory_editor',
            'permissions' => ['manage_items', 'view_rental_history'],
        ])->assertRedirect(route('roles.index'));

        $role = Role::where('name', 'inventory_editor')->firstOrFail();
        $this->assertTrue($role->hasPermissionTo('manage_items'));
        $this->assertTrue($role->hasPermissionTo('view_rental_history'));

        $this->actingAs($admin)->put(route('roles.update', $role), [
            'name' => 'inventory_editor',
            'permissions' => ['manage_items'],
        ])->assertRedirect(route('roles.index'));
        $this->assertTrue($role->fresh()->hasPermissionTo('manage_items'));
        $this->assertFalse($role->fresh()->hasPermissionTo('view_rental_history'));

        $this->actingAs($admin)->delete(route('roles.destroy', $role))
            ->assertRedirect(route('roles.index'));
        $this->assertModelMissing($role);
    }

    public function test_superadmin_dashboard_renders_monthly_activity_graph(): void
    {
        $this->travelTo('2026-12-28 10:00:00');
        $admin = $this->userWithRole('superadmin');
        Rental::factory()->for($admin)->create(['status' => 'approved', 'total_price' => 125000]);

        $this->actingAs($admin)->get(route('dashboard.superadmin'))
            ->assertOk()
            ->assertSee('Aktivitas penyewaan')
            ->assertSee('Status penyewaan')
            ->assertSee('Disetujui');
    }

    public function test_cashier_can_record_and_verify_fine_or_damage_payment(): void
    {
        $cashier = $this->userWithRole('kasir');
        $renter = $this->userWithRole('penyewa');
        $rental = Rental::factory()->for($renter)->create(['status' => 'returned']);
        ReturnRecord::create([
            'rental_id' => $rental->id,
            'returned_at' => now(),
            'late_days' => 2,
            'fine_amount' => 50000,
            'damage_fee' => 25000,
            'condition_notes' => 'Ada goresan kecil.',
            'condition_photo' => null,
            'checked_by' => $cashier->id,
        ]);

        $this->actingAs($cashier)->post(route('fine-payments.store'), [
            'rental_id' => $rental->id,
            'type' => 'fine',
            'method' => 'cash',
            'status' => 'verified',
        ])->assertRedirect(route('fine-payments.index'));

        $payment = FinePayment::sole();
        $this->assertSame('50000.00', $payment->amount);
        $this->assertSame('verified', $payment->status);
        $this->assertSame($cashier->id, $payment->verified_by);

        $this->actingAs($cashier)->put(route('fine-payments.update', $payment), [
            'rental_id' => $rental->id,
            'type' => 'fine',
            'method' => 'cash',
            'status' => 'pending',
        ])->assertSessionHasErrors('status');
        $this->assertSame('verified', $payment->refresh()->status);
    }

    public function test_staff_can_resolve_rental_qr_and_handover_the_rental(): void
    {
        $staff = $this->userWithRole('staf_gudang');
        $renter = $this->userWithRole('penyewa');
        $rental = Rental::factory()->for($renter)->create([
            'code' => 'KMI-TEST-QR',
            'status' => 'approved',
        ]);

        $this->actingAs($staff)->get(route('rentals.scan'))
            ->assertOk()
            ->assertSee('Pindai QR penyewaan')
            ->assertSee('qrScanner()', false);

        $this->actingAs($staff)->post(route('rentals.scan.resolve'), ['code' => $rental->code])
            ->assertOk()
            ->assertViewHas('rental', fn (Rental $viewRental): bool => $viewRental->is($rental))
            ->assertSee($rental->code);

        $this->actingAs($staff)->post(route('rentals.handover', $rental))
            ->assertRedirect(route('rentals.scan'));
        $this->assertSame('rented', $rental->refresh()->status);
    }

    public function test_cashier_with_fine_payment_audit_history_cannot_close_their_account(): void
    {
        $cashier = $this->userWithRole('kasir');
        $payment = $this->verifiedFinePayment($cashier);

        $this->actingAs($cashier)->from(route('profile.edit'))
            ->delete(route('profile.destroy'), ['password' => 'password'])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('error', 'Akunmu masih punya catatan transaksi. Hubungi admin untuk mengurusnya.');

        $this->assertAuthenticatedAs($cashier);
        $this->assertModelExists($cashier);
        $this->assertSame($cashier->id, $payment->refresh()->verified_by);
    }

    public function test_fine_payment_page_rejects_an_array_rental_prefill(): void
    {
        $cashier = $this->userWithRole('kasir');

        $this->actingAs($cashier)->getJson(route('fine-payments.index', ['rental' => ['1']]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('rental');
    }

    public function test_role_validation_errors_can_render_with_malformed_old_input(): void
    {
        $admin = $this->userWithRole('superadmin');

        $this->actingAs($admin)->from(route('roles.index'))
            ->post(route('roles.store'), [
                '_modal' => 'create-role',
                'name' => ['invalid'],
                'permissions' => 'manage_users',
            ])->assertRedirect(route('roles.index'))
            ->assertSessionHasErrors(['name', 'permissions']);

        $this->withCookie(config('session.cookie'), session()->getId())
            ->get(route('roles.index'))->assertOk()
            ->assertSee('Tambah role')
            ->assertSee('role="alert"', false);
        $this->assertDatabaseMissing('roles', ['name' => 'invalid']);
    }

    public function test_admin_cannot_delete_a_cashier_with_fine_payment_audit_history(): void
    {
        $admin = $this->userWithRole('superadmin');
        $cashier = $this->userWithRole('kasir');
        $payment = $this->verifiedFinePayment($cashier);

        $this->actingAs($admin)->from(route('users.index'))
            ->delete(route('users.destroy', $cashier))
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('error', 'Pengguna masih tercatat dalam transaksi dan tidak dapat dihapus.');

        $this->assertModelExists($cashier);
        $this->assertSame($cashier->id, $payment->refresh()->verified_by);
    }

    private function verifiedFinePayment(User $verifier): FinePayment
    {
        $renter = $this->userWithRole('penyewa');
        $rental = Rental::factory()->for($renter)->create(['status' => 'returned']);
        ReturnRecord::create([
            'rental_id' => $rental->id,
            'returned_at' => now(),
            'late_days' => 1,
            'fine_amount' => 25000,
            'damage_fee' => 0,
            'condition_notes' => 'Kondisi baik.',
            'checked_by' => $renter->id,
        ]);

        return FinePayment::create([
            'rental_id' => $rental->id,
            'type' => 'fine',
            'method' => 'cash',
            'amount' => 25000,
            'status' => 'verified',
            'verified_by' => $verifier->id,
            'paid_at' => now(),
        ]);
    }

    private function userWithRole(string $role): User
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }
}
