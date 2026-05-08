<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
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

        $roles = ['Admin' => 'Akses penuh seluruh sistem',
                  'Client' => 'User pelapor kendala',
                  'Helpdesk'=> 'Staf penerima laporan diluar Web', 
                  'Katim'=> 'Ketua tim teknis', 
                  'Teknisi' => 'Staf lapangan perbaikan',
                  ];

        foreach ($roles as $name => $desc) {
        Role::firstOrCreate(
            ['name' => $name, 'guard_name' => 'web'],
            ['description' => $desc] // Garis merah $desc akan hilang
        );
    }
    }
}
