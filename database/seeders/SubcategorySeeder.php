<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Subcategory;

class SubcategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subcategories = [
            // Subkategori Infrastruktur -> Tim Jaringan (ID: 1)
            ['team_id' => 1, 'name' => 'Internet Mati/Lambat'],
            ['team_id' => 1, 'name' => 'Masalah Kabel LAN/WiFi'],

            // Subkategori Aplikasi -> Tim Aplikasi (ID: 2)
            ['team_id' => 2, 'name' => 'Error Website OPD'],
            ['team_id' => 2, 'name' => 'Lupa Password Akun'],

            // Subkategori Persandian -> Tim Persandian (ID: 3)
            ['team_id' => 3, 'name' => 'Pemasangan / Pembaruan Sertifikat SSL'],
            ['team_id' => 3, 'name' => 'Masalah Tanda Tangan Elektronik (TTE)'],
        ];

        foreach ($subcategories as $sub) {
            Subcategory::updateOrCreate(
                ['name' => $sub['name']], // Cek berdasarkan nama agar tidak duplikat
                [
                    'team_id' => $sub['team_id'],
                ]
            );
        }
    }
}
