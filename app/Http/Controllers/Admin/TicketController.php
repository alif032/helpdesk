<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\TicketRepositoryInterface;
use App\Repositories\Interfaces\SlaRepositoryInterface;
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
    }

    /**
     * Menampilkan halaman monitoring tiket untuk Admin.
     */
    public function monitoring()
    {
        return Inertia::render('Admin/Monitoring', [
            // Gunakan getAllTickets() sesuai dengan yang dideklarasikan di Interface
            'tickets' => $this->ticketRepository->getAllTickets() 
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