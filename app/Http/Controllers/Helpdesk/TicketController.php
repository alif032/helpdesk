<?php

namespace App\Http\Controllers\Helpdesk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Repositories\Interfaces\TicketRepositoryInterface;
use App\Models\Subcategory;
use App\Models\Opd;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    protected $ticketRepo;

    public function __construct(TicketRepositoryInterface $ticketRepo)
    {
        $this->ticketRepo = $ticketRepo;
        $this->middleware(['role:Helpdesk']);
    }

    /** Tampilan daftar tiket yang diinput oleh Helpdesk */
    public function index()
    {
        return Inertia::render('Helpdesk/Tickets/Index', [
            'tickets' => $this->ticketRepo->getMyTickets(Auth::id()),
            'stats' => $this->ticketRepo->getStatsByRole('Helpdesk', Auth::user()),
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'href' => route('helpdesk.dashboard')],
                ['title' => 'Input Laporan', 'href' => route('helpdesk.tickets.index')],
            ],
        ]);
    }

    /** Form tambah tiket (Helpdesk memilih OPD pelapor) */
    public function create()
    {
        return Inertia::render('Helpdesk/Tickets/Create', [
            'subcategories' => Subcategory::with('team')->get(),
            // Helpdesk butuh daftar OPD untuk memilih siapa yang melapor
            'opds' => Opd::orderBy('name', 'asc')->get(),
        ]);
    }

    /** Proses simpan tiket */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'source' => 'required|in:WhatsApp,Surat,Telepon,Lisan,Email',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'subcategory_id' => 'required|exists:subcategories,id',
            'opd_id' => 'required|exists:opds,id', // Wajib karena melapor atas nama OPD lain
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($request->hasFile('attachment')) {
            $validated['attachment'] = $request->file('attachment')->store('tickets/attachments', 'public');
        }

        // Jalankan repo dengan source 'Helpdesk'
        $this->ticketRepo->create($validated, 'Helpdesk');

        return redirect()->route('helpdesk.tickets.index')
            ->with('success', 'Laporan berhasil diinput ke sistem.');
    }

    /** Detail Tiket & Timeline */
    public function show($id)
    {
        $ticket = $this->ticketRepo->getById($id);

        // Security: Pastikan helpdesk hanya bisa lihat tiket yang dia input sendiri
        // (Atau sesuaikan jika helpdesk boleh lihat semua tiket)
        if ($ticket->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke tiket ini.');
        }

        return Inertia::render('Helpdesk/Tickets/Show', [
            'ticket' => $ticket,
            'histories' => $this->ticketRepo->getTicketProgress($id)
        ]);
    }
}
