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
    }

    /**
     * Menampilkan halaman monitoring tiket untuk Admin.
     */
    public function monitoring()
    {
        // Ambil data secara dinamis dari database
        $opds = Opd::all();
        $slas = Sla::all();
        $statuses = ['Baru', 'Diproses', 'Selesai', 'Pending', 'Overdue'];

        // Ambil data tiket
        $tickets = $this->ticketRepository->getAllTickets();

        // TAMBAHKAN BARIS INI: Pastikan relasi OPD dan Histories terbaca
        $tickets->loadMissing(['user.opd', 'histories.user', 'subcategory.team']);

        return Inertia::render('Admin/Monitoring', [
            'tickets'  => $tickets,
            'opds'     => $opds,
            'slas'     => $slas,
            'statuses' => $statuses,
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