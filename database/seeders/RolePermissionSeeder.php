<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['admin', 'ekraf', 'pubdok', 'BPM'];

        $permissions = [
            'user.view',
            'user.create',
            'user.update',
            'user.delete',

            'role.view',
            'role.create',
            'role.update',
            'role.delete',

            'permission.view',
            'permission.create',
            'permission.update',
            'permission.delete',

            'information.view',
            'information.create',
            'information.update',
            'information.delete',

            'library.view',
            'library.create',
            'library.update',
            'library.delete',

            'kegiatan.view',
            'kegiatan.create',
            'kegiatan.update',
            'kegiatan.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        foreach ($roles as $roleName) {
            $role = Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);

            if ($roleName === 'admin') {
                $role->syncPermissions($permissions);
            }

            if ($roleName === 'BPM') {
                $role->givePermissionTo([
                    'kegiatan.view',
                    'kegiatan.create',
                    'kegiatan.update',
                    'kegiatan.delete',
                ]);
            }
        }
    }
}
