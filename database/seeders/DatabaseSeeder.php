<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // PANGGIL ROLE SEEDER DULU
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            RolePermissionSeeder::class,
            TeamSeeder::class,
            OpdSeeder::class,
            SubcategorySeeder::class,
            SourceInformationSeeder::class,
            UserSeeder::class,
            SlaSeeder::class,
        ]);
    }
}
