<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Bersihkan cache permission
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Daftar role SEKENOVA
        $roles = [
            'admin',           // Admin 1 - Rika
            'admin_keuangan',  // Admin 2 - Maha
            'user',            // Pembeli sekaligus Penjual - Julian

            // Dipertahankan sementara untuk kompatibilitas
            // dengan akun dan fitur lama.
            'penjual',
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate([
                'name' => $role,
                'guard_name' => 'web',
            ]);
        }

        // Bersihkan cache kembali
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}