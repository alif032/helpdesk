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
                // Menggunakan updateOrCreate agar jika data sudah ada, hanya kolom nilainya yang diubah
                // Tanpa membuat baris baru yang bisa membuat data lama terasa 'hilang'
                $this->model->updateOrCreate(
                    ['priority' => $p], // Kunci unik: Priority (Urgent/High/etc)
                    [
                        'name'            => "SLA $p",
                        'resolution_time' => $data[$key] * 60, // Simpan dalam menit agar konsisten
                        'auto_close_days' => $data['auto_close'] ?? 24, // Dalam hitungan jam
                        'description'     => "Auto-close jika tidak respon " . ($data['auto_close'] ?? 24) . " Jam",
                        'response_time'   => 1
                    ]
                );
            }
        }
    }

    // ROBOT ADMIN UNTUK SISTEM AUTO-CLOSE TICKET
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