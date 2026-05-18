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
        
        foreach ($priorities as $p) {
            $key = strtolower($p) . '_priority';
            if (isset($data[$key])) {
                // PAKAI create() supaya barisnya nambah terus (jadi riwayat)
                $this->model->create([
                    'name'            => "SLA $p",
                    'priority'        => $p,
                    'resolution_time' => $data[$key] * 60,
                    'auto_close_days' => $data['auto_close'] ?? 24,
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
        $settings = $this->model->latest()->first(); 
        $hoursLimit = $settings ? $settings->auto_close_days : 24;

        return Ticket::where('status', Ticket::STATUS_WAITING_CONFIRMATION)
            ->where('updated_at', '<=', now()->subHours($hoursLimit))
            ->update([
                'status'        => Ticket::STATUS_SELESAI,
                'completed_at'  => now(),
                'system_note'   => "Tiket ditutup otomatis oleh sistem karena client tidak mengkonfirmasi dalam $hoursLimit jam."
        ]);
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