<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissionsByRole = [
            'superadmin' => [
                'manage_users', 'manage_roles', 'manage_categories', 'manage_rentals', 'view_rental_history', 'view_all_rentals',
                'view_payments', 'view_all_payments', 'verify_payments', 'upload_payment_proof', 'record_fine_payments',
                'view_rental_qr', 'scan_rental_qr', 'handover_items', 'process_returns', 'view_dashboard_graphs', 'export_reports',
            ],
            'kasir' => ['view_rental_history', 'view_all_rentals', 'view_payments', 'view_all_payments', 'verify_payments', 'record_fine_payments'],
            'staf_gudang' => ['manage_items', 'manage_rentals', 'view_rental_history', 'view_all_rentals', 'view_rental_qr', 'scan_rental_qr', 'handover_items', 'process_returns'],
            'penyewa' => ['browse_catalog', 'create_rentals', 'upload_payment_proof', 'view_payments', 'view_rental_qr', 'view_rental_history'],
        ];

        foreach ($permissionsByRole as $roleName => $permissions) {
            $role = Role::findOrCreate($roleName, 'web');
            $role->syncPermissions(array_map(
                fn (string $permission): Permission => Permission::findOrCreate($permission, 'web'),
                $permissions,
            ));
        }
    }
}
