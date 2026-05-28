<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Sla;
use Illuminate\Database\Seeder;

class SlaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // Data awal agar pengaturan SLA di temanmu tidak kosong
        $priorities = ['Urgent', 'High', 'Medium', 'Low'];
        
        foreach ($priorities as $p) {
            Sla::create([
                'name'            => "SLA $p",
                'priority'        => $p,
                'resolution_time' => 60, // Default 1 jam (dalam menit)
                'auto_close_days' => 24, // Default 24 jam
                'description'     => 'Data awal sistem',
                'response_time'   => 1
            ]);
        }
    }
}
