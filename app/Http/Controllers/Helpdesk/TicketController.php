<?php

namespace App\Http\Controllers\Helpdesk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Repositories\Interfaces\TicketRepositoryInterface;
use App\Models\Subcategory;
use App\Models\Opd;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Models\SourceInformation;
use App\Models\Ticket;

class TicketController extends Controller
{
    protected $ticketRepo;

    public function __construct(TicketRepositoryInterface $ticketRepo)
    {
        $this->ticketRepo = $ticketRepo;
        $this->middleware(['role:Helpdesk']);
    }

    /** Tampilan daftar tiket selesai yang diinput oleh Helpdesk */
    public function index()
    {
        Gate::authorize('ticket.view.own');

        $completedTickets = Ticket::where('user_id', Auth::id())
            ->where('status', Ticket::STATUS_SELESAI)
            ->with(['team', 'subcategory', 'opd', 'source_information'])
            ->latest()
            ->get();

        return Inertia::render('Helpdesk/Tickets/Index', [
            'tickets' => $completedTickets,
            'stats' => $this->ticketRepo->getStatsByRole('Helpdesk', Auth::user())
        ]);
    }

    /** Form tambah tiket dan tiket aktif */
    public function create(Request $request)
    {
        Gate::authorize('ticket.create');

        // Capture parameter pencarian dan filter dari frontend
        $filters = $request->only(['search', 'subcategory_id']);

        // Query tiket aktif milik Helpdesk login (status != SELESAI)
        $activeTickets = Ticket::where('user_id', Auth::id())
            ->where('status', '!=', Ticket::STATUS_SELESAI)
            ->with(['team', 'subcategory', 'opd', 'source_information'])
            // Filter Berdasarkan Kata Kunci (Nomor Tiket dan Judul)
            ->when(!empty($filters['search']), function ($query) use ($filters) {
                $query->where(function ($q) use ($filters) {
                    $q->where('no_tiket', 'like', '%' . $filters['search'] . '%')
                        ->orWhere('title', 'like', '%' . $filters['search'] . '%');
                });
            })
            // Filter Berdasarkan Subkategori (jika dipilih)
            ->when(!empty($filters['subcategory_id']), function ($query) use ($filters) {
                $query->where('subcategory_id', $filters['subcategory_id']);
            })
            ->latest()
            ->get();

        return Inertia::render('Helpdesk/Tickets/Create', [
            'activeTickets' => $activeTickets,
            'subcategories' => Subcategory::with('team')->get(),
            'opds' => Opd::orderBy('name', 'asc')->get(),
            'sources' => SourceInformation::where('name', '!=', 'Portal')->get(),
            'filters' => $filters, // Dikirim balik agar input pencarian di Vue tidak ter-reset
        ]);
    }

    /** Proses simpan tiket */
    public function store(Request $request)
    {
        Gate::authorize('ticket.create');

        $validated = $request->validate([
            'source_information_id' => 'required|exists:source_information,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'subcategory_id' => 'required|exists:subcategories,id',
            'opd_id' => 'required|exists:opds,id',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
        ]);

        if ($request->hasFile('attachment')) {
            $validated['attachment'] = $request->file('attachment')->store('tickets/attachments', 'public');
        }

        $this->ticketRepo->create($validated, 'Helpdesk');

        return redirect()->route('helpdesk.tickets.create')
            ->with('success', 'Laporan berhasil diinput.');
    }

    /** Detail Tiket & Timeline */
    public function show($id)
    {
        Gate::authorize('ticket.view.own');

        $ticket = $this->ticketRepo->getById($id);

        if ($ticket->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke tiket ini.');
        }

        return Inertia::render('Helpdesk/Tickets/Show', [
            'ticket' => $ticket,
            'histories' => $this->ticketRepo->getTicketProgress($id)
        ]);
    }

    /**
     * Unggah Lampiran Susulan oleh Helpdesk
     */
    public function uploadAttachment(Request $request, $id)
    {
        Gate::authorize('ticket.view.own');

        $request->validate([
            'attachment' => 'required|file|mimes:jpg,jpeg,png,pdf|max:20480',
        ]);

        $ticket = $this->ticketRepo->getById($id);

        // Validasi keamanan: Pastikan tiket ini memang diinput oleh Helpdesk yang sedang login
        if ($ticket->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah tiket ini.');
        }

        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('tickets/attachments', 'public');

            // Menggunakan fungsi repository yang sama dengan Client
            $this->ticketRepo->updateAttachment($id, $path);
        }

        return back()->with('success', 'Lampiran berhasil ditambahkan.');
    }
}
