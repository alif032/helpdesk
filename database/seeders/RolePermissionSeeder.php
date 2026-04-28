<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Reset cache Spatie (Wajib agar perubahan langsung terbaca)
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // 2. Ambil semua Role yang sudah ada atau buat jika belum ada
        $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $client = Role::firstOrCreate(['name' => 'Client', 'guard_name' => 'web']);
        $helpdesk = Role::firstOrCreate(['name' => 'Helpdesk', 'guard_name' => 'web']);
        $katim = Role::firstOrCreate(['name' => 'Katim', 'guard_name' => 'web']);
        $teknisi = Role::firstOrCreate(['name' => 'Teknisi', 'guard_name' => 'web']);

        // --- 3. ADMIN: SUPER USER ---
        // Admin mendapatkan semua hak akses manajemen sistem dan monitoring global
        $admin->syncPermissions(Permission::all());

        // --- 4. CLIENT (OPD): PELAPOR ---
        $client->syncPermissions([
            'dashboard.view',
            'profile.manage',
            'ticket.create',
            'ticket.view.own',
        ]);

        // --- 5. HELPDESK: FRONT OFFICE ---
        $helpdesk->syncPermissions([
            'dashboard.view',
            'profile.manage',
            'ticket.create',
            'ticket.view.own',
            'ticket.view.history', // Helpdesk butuh lihat riwayat untuk tracking manual
        ]);

        // --- 6. KATIM: MANAGER BIDANG (FULL DELEGATION) ---
        $katim->syncPermissions([
            'dashboard.view',
            'profile.manage',
            'ticket.handle.team',       // Melihat & mengelola antrean di bidangnya
            'ticket.view.history',
            'ticket.set_pending',        // Memberikan izin tunda secara teknis
            'ticket.forward_myteam',     // Mengatur antrean internal tim
            'ticket.forward_otherteam',  // Membuang tiket jika salah kategori ke bidang lain
            'ticket.forward_technician', // DELEGASI: Menunjuk teknisi spesifik agar ter-lock
            'ticket.download_report',
        ]);

        // --- 7. TEKNISI: EKSEKUTOR (FOKUS TUGAS) ---
        $teknisi->syncPermissions([
            'dashboard.view',
            'profile.manage',
            'ticket.handle.team',       // Masih bisa lihat pool antrean bidangnya
            'ticket.handle.assigned',    // KHUSUS: Mengelola tiket yang sudah di-assign ke dia
            'ticket.view.history',
            'ticket.start_working',      // LOCKING: Menandai tiket sedang dikerjakan
            'ticket.complete',           // Menyelesaikan pekerjaan
            'ticket.download_report',    // Cetak bukti penyelesaian jika perlu
        ]);
    }
}
