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

    public function __construct(
        TicketRepositoryInterface $ticketRepository,
        SlaRepositoryInterface $slaRepository
    ) {
        $this->ticketRepository = $ticketRepository;
        $this->slaRepository = $slaRepository;

        $this->middleware('permission:ticket.view.all')->only('monitoring');
        $this->middleware('permission:sla.manage')->only('storeSla');
    }

    // MENAMPILKAN HALAMAN MONITORING (ADMIN)
    public function monitoring(Request $request) 
    {
        // --- LAZY TRIGGER: Otomatis jalankan Auto-Close saat halaman dibuka ---
        $this->slaRepository->handleAutoCloseTickets();

        $opds = Opd::all(); 
        $slas = Sla::all();
        $statuses = ['Baru', 'Proses', 'Selesai', 'Pending', 'Overdue'];

        $tickets = $this->ticketRepository->getFilteredTickets($request->all());

        $tickets->loadMissing([
            'user.opd', 
            'histories' => function($query) {
                $query->orderBy('created_at', 'asc')->with('user');
            }, 
            'subcategory.team',
            'slaConfig'
        ]);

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
        $request->validate([
            'urgent_priority' => 'required|numeric',
            'high_priority' => 'required|numeric',
            'medium_priority' => 'required|numeric',
            'low_priority' => 'required|numeric',
            'auto_close' => 'required|numeric',
        ]);

        $this->slaRepository->updateSettings($request->all());

        return redirect()->back()->with('success', 'Berhasil memperbarui pengaturan SLA!');
    }

    // FUNGSI UNTUK MENGUBAH STATUS KE WAITING CONFIRMATION
    public function setWaitingConfirmation($id)
    {
        $ticket = Ticket::findOrFail($id);

        // Perbaikan typo 'update_at' menjadi 'updated_at' agar tersimpan di DB
        $ticket->update([
            'status' => Ticket::STATUS_WAITING_CONFIRMATION,
            'updated_at' => now() 
        ]);

        return redirect()->back()->with('success', 'Tiket menunggu konfirmasi client.');
    }

   // Jika admin klik "Delegasi ke Teknisi"
    // Di TicketController.php
    public function delegate(Request $request, $id) 
    {
        $updatedTicket = $this->slaRepository->delegateToTeknisi($id, $request->user_id, $request->priority);
    
        // Pelayan (Controller) mengantar data ke frontend
        return back()->with('success', 'Delegasi berhasil!');
    }

    // Jika admin klik "Taruh di Pool"
    public function assignToPool(Request $request, $id) 
    {
        $this->slaRepository->assignToPool($id, $request->priority);
        return redirect()->back()->with('success', 'Tiket di Pool, menunggu diambil teknisi.');
    }
}