<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    public function up(): void
    {
        $permissions = [
            'record_fine_payments',
            'scan_rental_qr',
        ];

        foreach ($permissions as $permissionName) {
            Permission::findOrCreate($permissionName, 'web');
        }

        foreach (['superadmin', 'kasir'] as $roleName) {
            Role::where('name', $roleName)->where('guard_name', 'web')->first()
                ?->givePermissionTo(['record_fine_payments']);
        }

        Role::where('name', 'staf_gudang')->where('guard_name', 'web')->first()
            ?->givePermissionTo(['scan_rental_qr']);
        Role::where('name', 'superadmin')->where('guard_name', 'web')->first()
            ?->givePermissionTo(['scan_rental_qr']);
    }

    public function down(): void
    {
        foreach (['superadmin', 'kasir'] as $roleName) {
            Role::where('name', $roleName)->where('guard_name', 'web')->first()
                ?->revokePermissionTo(['record_fine_payments']);
        }

        foreach (['superadmin', 'staf_gudang'] as $roleName) {
            Role::where('name', $roleName)->where('guard_name', 'web')->first()
                ?->revokePermissionTo(['scan_rental_qr']);
        }

        Permission::where('guard_name', 'web')->whereIn('name', ['record_fine_payments', 'scan_rental_qr'])->delete();
    }
};
