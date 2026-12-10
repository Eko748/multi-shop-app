<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class KaryawanPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $menu = Menu::firstOrCreate(
            ['slug' => 'karyawan'],
            ['name' => 'Karyawan']
        );

        $permissionsData = [
            ['name' => 'GET /karyawan', 'alias' => 'Halaman Karyawan'],
            ['name' => 'POST /karyawan/post', 'alias' => 'Karyawan Create'],
            ['name' => 'PUT /karyawan/put', 'alias' => 'Karyawan Update'],
            ['name' => 'DELETE /karyawan/delete', 'alias' => 'Karyawan Delete'],
        ];

        $permissions = [];
        foreach ($permissionsData as $item) {
            $permissions[] = Permission::updateOrCreate(
                ['name' => $item['name'], 'guard_name' => 'web'],
                [
                    'menu_id' => $menu->id,
                    'alias' => $item['alias'],
                ]
            );
        }

        // Berikan semua hak akses Karyawan ke role Super User / Super Admin (id 1) dan role id 2 (Karyawan GPS)
        $roles = Role::whereIn('id', [1, 2])
            ->orWhereIn('name', ['Super User', 'Super Admin'])
            ->get();

        foreach ($roles as $role) {
            $role->givePermissionTo($permissions);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $this->command?->info('KaryawanPermissionSeeder berhasil dijalankan.');
    }
}
