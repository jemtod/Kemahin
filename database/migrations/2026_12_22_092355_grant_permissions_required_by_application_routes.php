<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    /**
     * @var array<string, list<string>>
     */
    private const NEW_ROLE_PERMISSIONS = [
        'superadmin' => [
            'manage_rentals', 'view_rental_history', 'view_all_rentals', 'view_payments', 'view_all_payments',
            'verify_payments', 'upload_payment_proof', 'view_rental_qr', 'handover_items', 'process_returns',
        ],
        'kasir' => ['view_rental_history', 'view_all_rentals', 'view_payments', 'view_all_payments'],
        'staf_gudang' => ['manage_rentals', 'view_rental_history', 'view_all_rentals', 'view_rental_qr'],
        'penyewa' => ['view_payments'],
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach (self::NEW_ROLE_PERMISSIONS as $roleName => $permissionNames) {
            $role = Role::query()->where('name', $roleName)->where('guard_name', 'web')->first();

            if ($role === null) {
                continue;
            }

            $permissions = array_map(
                fn (string $permissionName): Permission => Permission::findOrCreate($permissionName, 'web'),
                $permissionNames,
            );

            $role->givePermissionTo($permissions);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (self::NEW_ROLE_PERMISSIONS as $roleName => $permissionNames) {
            $role = Role::query()->where('name', $roleName)->where('guard_name', 'web')->first();
            $role?->revokePermissionTo($permissionNames);
        }
    }
};
