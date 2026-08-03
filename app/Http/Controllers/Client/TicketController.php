<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\TicketRepositoryInterface;
use Illuminate\Http\Request;
use App\Models\Subcategory;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Inertia\Inertia;

class TicketController extends Controller
{
    protected $ticketRepo;

    public function __construct(TicketRepositoryInterface $ticketRepo)
    {
        $this->ticketRepo = $ticketRepo;

        $this->middleware(['role:Client']);
    }

    /**
     * Tampilan Daftar Tiket (Index)
     */
    public function index(Request $request)
    {
        Gate::authorize('ticket.view.own');

        $user = auth()->user();
        $filters = $request->only(['search', 'status']);

        return Inertia::render('Client/Tickets/Index', [
            'tickets' => $this->ticketRepo->getMyTickets($user->id, $filters),
            'stats' => $this->ticketRepo->getStatsByRole('Client', $user),
            'filters' => $filters 
        ]);
    }

    /**
     * Form Tambah Aduan (Create)
     */
    public function create()
    {
        Gate::authorize('ticket.create');

        return Inertia::render('Client/Tickets/Create', [
            'subcategories' => Subcategory::with('team')->get(),
            'auth_user' => Auth::user()->load('opd')
        ]);
    }

    /**
     * Proses Simpan ke Database (Store)
     */
    public function store(Request $request)
    {
        Gate::authorize('ticket.create');

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'subcategory_id' => 'required|exists:subcategories,id',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
        ]);

        $validated['user_id'] = Auth::id();

        if ($request->hasFile('attachment')) {
            $validated['attachment'] = $request->file('attachment')->store('tickets/attachments', 'public');
        }

        $this->ticketRepo->create($validated, 'Client');

        return redirect()->route('client.tickets.index')->with('success', 'Laporan berhasil dibuat.');
    }

    /**
     * Detail Tiket & Timeline (Show)
     */
    public function show($id)
    {
        Gate::authorize('ticket.view.own');

        $ticket = $this->ticketRepo->getById($id);

        if ($ticket->opd_id !== auth()->user()->opd_id) {
            abort(403, 'Anda hanya dapat melihat tiket milik instansi Anda.');
        }

        $canConfirmStatus = ['Menunggu Konfirmasi'];

        return Inertia::render('Client/Tickets/Show', [
            'ticket' => $ticket,
            'histories' => $this->ticketRepo->getTicketProgress($id),
            'can_confirm' => in_array($ticket->status, $canConfirmStatus)
        ]);
    }

    /**
     * Konfirmasi Selesai (Confirm)
     */
    public function confirm($id)
    {
        Gate::authorize('ticket.view.own');

        $ticket = $this->ticketRepo->getById($id);

        if ($ticket->opd_id !== auth()->user()->opd_id) {
            abort(403);
        }

        $allowedStatuses = ['Menunggu Konfirmasi'];

        if (!in_array($ticket->status, $allowedStatuses)) {
            return back()->with('error', 'Tiket tidak dapat dikonfirmasi pada status saat ini.');
        }

        $this->ticketRepo->confirmByClient($id);

        return back()->with('success', 'Tiket telah berhasil dikonfirmasi dan dinyatakan Selesai.');
    }

    /**
     * Unggah Lampiran Susulan
     */
    public function uploadAttachment(Request $request, $id)
    {
        Gate::authorize('ticket.view.own');

        $request->validate([
            'attachment' => 'required|file|mimes:jpg,jpeg,png,pdf|max:20480',
        ]);

        $ticket = $this->ticketRepo->getById($id);

        if ($ticket->opd_id !== auth()->user()->opd_id) {
            abort(403, 'Anda hanya dapat mengelola tiket milik instansi Anda.');
        }

        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('tickets/attachments', 'public');

            $this->ticketRepo->updateAttachment($id, $path);
        }

        return back()->with('success', 'Lampiran berhasil ditambahkan.');
    }
}
