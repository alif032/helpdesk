<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SourceInformation;
use Illuminate\Support\Str;

class SourceInformationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sources = [
            [
                'name' => 'Portal', // WAJIB ADA untuk tiket yang diinput sendiri oleh Client
                'description' => 'Input mandiri melalui aplikasi oleh Client'
            ],
            [
                'name' => 'WhatsApp',
                'description' => 'Input manual dari pesan WA'
            ],
            [
                'name' => 'Telepon',
                'description' => 'Input manual dari panggilan telepon'
            ],
            [
                'name' => 'Surat',
                'description' => 'Input manual dari surat/nota dinas'
            ],
            [
                'name' => 'Lisan',
                'description' => 'Input manual dari pelapor datang langsung'
            ],
        ];

        foreach ($sources as $source) {
            SourceInformation::create($source);
        }
    }
}
