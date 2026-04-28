<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Opd;

class OpdSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $opds = [
            [
                'name' => 'Dinas Kesehatan',
                'code' => 'DINKES',
                'email' => 'dinkes@test.com',
                'address' => 'Jl. Kesehatan No. 10, Kota Karawang',
                'phone' => '0267-123456',
            ],
            [
                'name' => 'Dinas Pendidikan',
                'code' => 'DISDIK',
                'email' => 'disdik@test.com',
                'address' => 'Jl. Pendidikan No. 5, Kota Karawang',
                'phone' => '0267-654321',
            ],
            [
                'name' => 'Dinas Perhubungan',
                'code' => 'DISHUB',
                'email' => 'dishub@test.com',
                'address' => 'Jl. Raya Terminal No. 1',
                'phone' => '0267-888999',
            ],
            [
                'name' => 'Dinas Komunikasi dan Informatika',
                'code' => 'DISKOMINFO',
                'email' => 'diskominfo@test.com',
                'address' => 'Gedung Pemda II Lt. 3',
                'phone' => '0267-444555',
            ],
        ];

        foreach ($opds as $data) {
            // updateOrCreate akan mengecek 'code'. 
            // Jika DINKES sudah ada, dia cuma update alamat/teleponnya saja.
            Opd::updateOrCreate(
                ['code' => $data['code']],
                [
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'address' => $data['address'],
                    'phone' => $data['phone'],
                    'is_active' => true, // Setiap OPD yang di-seed otomatis aktif
                ]
            );
        }
    }
}
