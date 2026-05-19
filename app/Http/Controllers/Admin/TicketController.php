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

    /**
     * Constructor untuk menghubungkan interface ke controller.
     */
    public function __construct(
        TicketRepositoryInterface $ticketRepository,
        SlaRepositoryInterface $slaRepository
    ) {
        $this->ticketRepository = $ticketRepository;
        $this->slaRepository = $slaRepository;
        $this->middleware('permission:ticket.view.all')->only('monitoring');
        $this->middleware('permission:sla.manage')->only('storeSla');
    }

    /**
     * Menampilkan halaman monitoring tiket untuk Admin.
     */
    // Tambahkan Request $request di dalam kurung
    public function monitoring(Request $request) 
    {
        $opds = Opd::all();
        $slas = Sla::all();
        $statuses = ['Baru', 'Proses', 'Selesai', 'Pending', 'Overdue'];

        // Gunakan fungsi yang sudah mendukung filter
        $tickets = $this->ticketRepository->getFilteredTickets($request->all());

        // PERBAIKAN: Mengurutkan history agar urutannya runtut (Client selalu di baris pertama)
        $tickets->loadMissing([
            'user.opd', 
            'histories' => function($query) {
                $query->orderBy('created_at', 'asc')->with('user');
            }, 
            'subcategory.team'
        ]);

        return Inertia::render('Admin/Monitoring/Index', [
            'tickets'  => $tickets,
            'opds'     => $opds,
            'slas'     => $slas,
            'statuses' => $statuses,
            'filters'  => $request->only(['search', 'status', 'priority', 'opd_id']),
        ]);
    }

    /**
     * Menyimpan atau memperbarui pengaturan SLA dari admin.
     */
    public function storeSla(Request $request)
    {
        // Validasi inputan form SLA
        $request->validate([
            'urgent_priority' => 'required|numeric',
            'high_priority' => 'required|numeric',
            'medium_priority' => 'required|numeric',
            'low_priority' => 'required|numeric',
            'auto_close' => 'required|numeric',
        ]);

        // Meneruskan ke SlaRepository
        $this->slaRepository->updateSettings($request->all());

        return redirect()->back()->with('success', 'Berhasil memperbarui pengaturan SLA!');
    }
}