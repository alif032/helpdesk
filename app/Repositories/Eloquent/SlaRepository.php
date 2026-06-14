<?php

namespace App\Repositories\Eloquent;

use App\Models\Sla;
use App\Models\Ticket;
use App\Repositories\Interfaces\SlaRepositoryInterface;

class SlaRepository implements SlaRepositoryInterface
{
    protected $model;

    public function __construct(Sla $sla)
    {
        $this->model = $sla;
    }

    public function getAll()
    {
        // Ambil semua termasuk yang terakhir diupdate agar muncul di riwayat
        return $this->model->latest()->get();
    }

    public function updateSettings(array $data) 
    {
        $priorities = ['Urgent', 'High', 'Medium', 'Low'];
        
        // Pastikan kita menangkap nilai yang dikirim dari form
        $autoCloseValue = isset($data['auto_close']) ? (int)$data['auto_close'] : 24;
        
        foreach ($priorities as $p) {
            $key = strtolower($p) . '_priority';
            if (isset($data[$key])) {
                $this->model->create([
                    'name'            => "SLA $p",
                    'priority'        => $p,
                    'resolution_time' => $data[$key] * 60,
                    'auto_close_days' => $autoCloseValue, // Gunakan variabel yang ditangkap di atas
                    'description'     => "Perubahan pada " . now()->format('d/m/Y H:i'),
                    'response_time'   => 1
                ]);
            }
        }
    }

    // SISTEM AUTO-CLOSE TICKET
    // Mengambil latest agar dinamis dan mengambil data terbaru  
    public function handleAutoCloseTickets() 
    {
        // Ambil semua tiket yang menunggu konfirmasi
        $tickets = Ticket::where('status', Ticket::STATUS_WAITING_CONFIRMATION)->get();

        foreach ($tickets as $ticket) {
            /** @var \App\Models\Ticket $ticket */
            
            // Memaksa pengambilan record SLA terbaru untuk prioritas tiket ini
            // Kita gunakan orderBy('created_at', 'desc') untuk memastikan baris paling akhir
            $slaConfig = Sla::where('priority', $ticket->priority)->latest()->first();
            \Log::info("DEBUG SLA: Tiket {$ticket->id} (Prioritas: {$ticket->priority}) menggunakan SLA ID: " . ($slaConfig->id ?? 'NULL') . " dengan auto_close: " . ($slaConfig->auto_close_days ?? '24'));
            $hoursLimit = $slaConfig ? (int)$slaConfig->auto_close_days : 24; 
            
            // Logika perbandingan waktu
            if ($ticket->updated_at <= now()->subHours($hoursLimit)) {
                $ticket->update([
                    'status' => 'selesai',
                    'completed_at' => now()
                ]);
                
                $ticket->histories()->create([
                    'description' => 'Tiket ditutup otomatis setelah ' . $hoursLimit . ' jam (Konfigurasi: ' . $slaConfig->id . ')'
                ]);
            }
        }
    }
    //FUNGSI SLA PRIORITAS AKTIF KETIKA TIKET DI TENTUKA PRIORITAS OLEH KATIM
    public function assignPriorityByKatim($ticketId, string $priority)
    {
        $ticket = Ticket::findOrFail($ticketId);
        $ticket->update([
            'priority' => $priority,
            'deadline' => null // Dipastikan NULL sampai diambil oleh teknisi
        ]);
    }

    // FUNGSI CONTROLER Teknisi klik "Ambil Kerja" (SLA Mulai AKTFI Hitung Mundur)
    public function startSlaByTeknisi($ticketId)
    {
        $ticket = Ticket::findOrFail($ticketId);
        
        if ($ticket->priority) {
            $slaConfig = $this->findByPriority($ticket->priority);
            if ($slaConfig) {
                $ticket->update([
                    'status' => 'PROSES', // Menyesuaikan dengan data status sistem kamu
                    'deadline' => now()->addMinutes($slaConfig->resolution_time)
                ]);
            }
        }
    }

    // FUNGSI 1: Katim mendelegasikan LANGSUNG ke Teknisi
    // Pastikan di SlaRepository.php
    public function delegateToTeknisi($ticketId, $teknisiId, string $priority)
    {
        $ticket = Ticket::findOrFail($ticketId);
        $slaConfig = $this->findByPriority($priority);

        // 1. Hitung durasi dalam menit (Pastikan ini sesuai dengan setup SLA Anda)
        $minutes = $slaConfig ? ($slaConfig->resolution_time / 60) : 60;

        // 2. Tentukan waktu tenggat (deadline) SEKARANG + durasi
        $deadline = now()->addMinutes($minutes);

        // 3. Update database dengan deadline dan status 'Proses'
        $ticket->update([
            'user_id'  => $teknisiId,
            'priority' => $priority,
            'deadline' => $deadline, // <--- INI KUNCI AGAR SLA MUNCUL
            'status'   => 'Proses'   // Pastikan status ini sama persis dengan yang di-check di frontend
        ]);

        return $ticket->fresh();
    }

    public function transferTicket($ticketId, $newTeknisiId)
    {
        $ticket = Ticket::findOrFail($ticketId);
        $ticket->update([
            'user_id' => $newTeknisiId
        ]);
        
        $ticket->histories()->create([
            'description' => "Tiket dialihkan ke teknisi lain oleh sistem."
        ]);
    }

// FUNGSI 2: Katim menaruh di POOL (Tanpa Teknisi)
    public function assignToPool($ticketId, string $priority)
    {
        $ticket = Ticket::findOrFail($ticketId);
        
        // SLA TIDAK JALAN (Deadline tetap null) karena user_id tetap null
        $ticket->update([
            'user_id'  => null, 
            'priority' => $priority,
            'deadline' => null, 
            'status'   => 'Baru' 
        ]);

        $ticket->histories()->create([
            'description' => "Tiket ditaruh di Pool. Menunggu teknisi mengambil."
        ]);
    }

    // FUNGSI BOILERPLATE
    public function findByPriority(string $priority) 
    {
        // Ambil pengaturan TERBARU untuk prioritas tertentu
        return $this->model->where('priority', $priority)->latest()->first();
    }

    public function store(array $data) 
    { 
        return $this->model->create($data); 
    }

    public function update($id, array $data) 
    { 
        return $this->model->findOrFail($id)->update($data); 
    }

    public function delete($id) 
    { 
        return $this->model->destroy($id); 
    }
}