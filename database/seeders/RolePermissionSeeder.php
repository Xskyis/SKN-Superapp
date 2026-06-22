<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'manage employees',
            'manage job classes',
            'manage attendances',
            'approve requests',
            'manage payroll',
            'view hrd dashboard',
            'view finance dashboard',
            'submit attendance',
            'submit leave request',
            'view own salary',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $pegawai = Role::findOrCreate('pegawai', 'web');
        $hrd = Role::findOrCreate('hrd', 'web');
        $keuangan = Role::findOrCreate('keuangan', 'web');

        $pegawai->syncPermissions([
            'submit attendance',
            'submit leave request',
            'view own salary',
        ]);

        $hrd->syncPermissions([
            'manage employees',
            'manage job classes',
            'manage attendances',
            'approve requests',
            'view hrd dashboard',
        ]);

        $keuangan->syncPermissions([
            'manage payroll',
            'view finance dashboard',
        ]);
    }
}
