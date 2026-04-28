<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Team;
use App\Models\Opd;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Team
        $timJaringan = Team::where('name', 'Tim Jaringan')->first()?->id;
        $timAplikasi = Team::where('name', 'Tim Aplikasi')->first()?->id;
        $timInfrastruktur = Team::where('name', 'Tim Infrastruktur')->first()?->id;

        // OPD
        $opdDinkes = Opd::where('code', 'DINKES')->first()?->id;
        $opdDisdik = Opd::where('code', 'DISDIK')->first()?->id;
        $opdDishub = Opd::where('code', 'DISHUB')->first()?->id;
        $opdDiskominfo = Opd::where('code', 'DISKOMINFO')->first()?->id;

        $users = [
            // 1. SUPER ADMIN (Akses penuh seluruh sistem)
            [
                'name' => 'Super Admin Kominfo',
                'email' => 'admin@test.com',
                'role' => 'Admin',
                'team' => null,
                'opd' => $opdDiskominfo,
            ],

            // 2. HELPDESK 
            [
                'name' => 'Helpdesk Kominfo',
                'email' => 'helpdesk@test.com',
                'role' => 'Helpdesk',
                'team' => null,
                'opd' => $opdDiskominfo,
            ],

            // 3. KETUA TIM (KATIM) - Terikat ke Tim Spesifik
            [
                'name' => 'Katim Jaringan',
                'email' => 'katim.jaringan@test.com',
                'role' => 'Katim',
                'team' => $timJaringan,
                'opd' => $opdDiskominfo,
            ],
            [
                'name' => 'Katim Aplikasi',
                'email' => 'katim.aplikasi@test.com',
                'role' => 'Katim',
                'team' => $timAplikasi,
                'opd' => $opdDiskominfo,
            ],
            [
                'name' => 'Katim Infrastruktur',
                'email' => 'katim.infrastruktur@test.com',
                'role' => 'Katim',
                'team' => $timInfrastruktur,
                'opd' => $opdDiskominfo,
            ],

            // 4. TEKNISI - Terikat ke Tim yang sama dengan Katimnya
            [
                'name' => 'Teknisi Jaringan A',
                'email' => 'teknisi.jaringan.a@test.com',
                'role' => 'Teknisi',
                'team' => $timJaringan,
                'opd' => $opdDiskominfo,
            ],
                        [
                'name' => 'Teknisi Jaringan B',
                'email' => 'teknisi.jaringan.b@test.com',
                'role' => 'Teknisi',
                'team' => $timJaringan,
                'opd' => $opdDiskominfo,
            ],
            [
                'name' => 'Teknisi Aplikasi A',
                'email' => 'teknisi.aplikasi.a@test.com',
                'role' => 'Teknisi',
                'team' => $timAplikasi,
                'opd' => $opdDiskominfo,
            ],
            [
                'name' => 'Teknisi Aplikasi B',
                'email' => 'teknisi.aplikasi.b@test.com',
                'role' => 'Teknisi',
                'team' => $timAplikasi,
                'opd' => $opdDiskominfo,
            ],
            [
                'name' => 'Teknisi Infrastruktur A',
                'email' => 'teknisi.infrastruktur.a@test.com',
                'role' => 'Teknisi',
                'team' => $timInfrastruktur,
                'opd' => $opdDiskominfo,
            ],
            [
                'name' => 'Teknisi Infrastruktur B',
                'email' => 'teknisi.infrastruktur.b@test.com',
                'role' => 'Teknisi',
                'team' => $timInfrastruktur,
                'opd' => $opdDiskominfo,
            ],

            // 5. CLIENT (User dari OPD luar)
            [
                'name' => 'Staff Dinas Kesehatan',
                'email' => 'client1@test.com',
                'role' => 'Client',
                'team' => null,
                'opd' => $opdDinkes,
            ],
            [
                'name' => 'Staff Dinas Pendidikan',
                'email' => 'client2@test.com',
                'role' => 'Client',
                'team' => null,
                'opd' => $opdDisdik,
            ],
        ];

        foreach ($users as $data) {
            // Gunakan updateOrCreate agar tidak error Duplicate Entry saat dijalankan ulang
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'team_id' => $data['team'],
                    'opd_id' => $data['opd'],
                ]
            );

            // Assign role (Spatie Permission)
            if (!$user->hasRole($data['role'])) {
                $user->assignRole($data['role']);
            }
        }
    }
}
