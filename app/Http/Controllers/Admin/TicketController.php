<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\TicketRepositoryInterface;
use App\Repositories\Interfaces\SlaRepositoryInterface;
use App\Models\Opd;
use App\Models\Sla;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TicketController extends Controller
{
    protected $ticketRepository;
    protected $slaRepository;

    // MENGHUBUNGKAN INTERFACE KE CONTROLLER
    public function __construct(
        TicketRepositoryInterface $ticketRepository,
        SlaRepositoryInterface $slaRepository
    ) {
        $this->ticketRepository = $ticketRepository;
        $this->slaRepository = $slaRepository;

        // Memasang hak akses yang hanya boleh membuka monitoring
        $this->middleware('permission:ticket.view.all')->only('monitoring');
        $this->middleware('permission:sla.manage')->only('storeSla');
    }

   
    // MENAMPILKAN HALAMAN MONITROING (ADMIN)
    public function monitoring(Request $request) 
    {
        //Mengambil seluruh data opd database untuk fitur filter 
        $opds = Opd::all(); 
        
        //Mengambil seluruh data Sla dari database
        $slas = Sla::all();

        //Membuat array statis berisi daftar priority untuk dropdown filter
        $statuses = ['Baru', 'Proses', 'Selesai', 'Pending', 'Overdue'];

        //Mengambil data ticket disaring dari repository sesuai  parameter pencarian
        $tickets = $this->ticketRepository->getFilteredTickets($request->all());

        //Mengurutkan history agar urutannya runtut (Client selalu di baris pertama)
        $tickets->loadMissing([
            'user.opd', 
            'histories' => function($query) {
                //Mengurutkan riwayat waktu dari yang paling lama ke terbaru dan mengubah statusnya
                $query->orderBy('created_at', 'asc')->with('user');
            }, 
            //Memuat data subkategori tiket beserta tim teknis yang bertanggung jawab
            'subcategory.team'
        ]);

        // Merender dan membuka halaman tampilan Vue yang terletak di folder 'Admin/Monitoring/Index'
        return Inertia::render('Admin/Monitoring/Index', [
            'tickets'  => $tickets,
            'opds'     => $opds,
            'slas'     => $slas,
            'statuses' => $statuses,
            'filters'  => $request->only(['search', 'status', 'priority', 'opd_id']),
        ]);
    }

    // MENYIMPAN DAN MEMPERBAHARUI PENGATURAN SLA (ADMIN)
    public function storeSla(Request $request)
    {
        // Validasi inputan dari PengaturanSLA
        $request->validate([
            'urgent_priority' => 'required|numeric',
            'high_priority' => 'required|numeric',
            'medium_priority' => 'required|numeric',
            'low_priority' => 'required|numeric',
            'auto_close' => 'required|numeric',
        ]);

        // Meneruskan data ke SlaRepository
        $this->slaRepository->updateSettings($request->all());

        return redirect()->back()->with('success', 'Berhasil memperbarui pengaturan SLA!');
    }
}