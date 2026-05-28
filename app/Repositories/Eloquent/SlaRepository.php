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
            'sla_deadline' => null // Dipastikan NULL sampai diambil oleh teknisi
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
                    'sla_deadline' => now()->addMinutes($slaConfig->resolution_time)
                ]);
            }
        }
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