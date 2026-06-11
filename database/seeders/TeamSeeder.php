<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Team;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teams = [
            ['id' => 1, 'name' => 'Infrastruktur', 'description' => 'Menangani infrastruktur jaringan dan internet.'],
            ['id' => 2, 'name' => 'Aplikasi', 'description' => 'Menangani pengembangan dan error aplikasi/website.'],
            ['id' => 3, 'name' => 'Persandian', 'description' => 'Menangani server, virtual machine, dan hosting.'],
        ];

        foreach ($teams as $team) {
            Team::updateOrCreate(['id' => $team['id']], $team);
        }
    }
}
