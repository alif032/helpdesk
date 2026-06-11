<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            // --- DASAR ---
            'dashboard.view',
            'profile.manage',

            // --- AKSES DATA (READ & HANDLE) ---
            'ticket.view.all',          // Admin: Lihat semua tanpa filter
            'ticket.handle.team',       // Katim & Teknisi: Kelola tiket berbasis tim (semua tiket yang masuk ke timnya)
            'ticket.handle.assigned',   // Teknisi: Kelola tiket yang ditunjuk ke dirinya
            'ticket.view.own',          // Client & Helpdesk: Tiket yang dibuat sendiri
            'ticket.view.history',      // Semua: Lihat arsip selesai

            // --- OPERASIONAL (ACTION) ---
            'ticket.create',            // Membuat tiket
            'ticket.start_working',     // Teknisi mulai mengerjkan tugas agar tidak bentrok dengan teknisi lain (Locking)
            'ticket.set_pending',       // Katim: Menunda dengan alasan teknis
            'ticket.complete',          // Teknisi: Menyelesaikan pekerjaan
            'ticket.download_report',   // Cetak laporan PDF

            // --- DELEGASI & FORWARDING (KHUSUS KATIM/ADMIN) ---
            'ticket.forward_myteam',    // Masukkan tiket ke antrean internal tim
            'ticket.forward_otherteam', // Lempar ke bidang lain (salah kategori)
            'ticket.forward_technician', // Tunjuk teknisi spesifik (Delegasi)

            // --- KHUSUS TEKNISI ---
            'ticket.handover_task',     // KHUSUS TEKNISI: Hak akses untuk melempar/mengoper tugas setengah jalan ke rekan sesama teknisi

            // --- MANAGEMENT (ADMIN ONLY) ---
            'user.manage',
            'role.manage',
            'opd.manage',
            'sla.manage',
            'category.manage',
            'subcategory.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission, 'guard_name' => 'web'],
                ['description' => 'Izin akses untuk ' . str_replace('.', ' ', $permission)]
            );
        }
    }
}
