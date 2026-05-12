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

        // Middleware role tetap dipertahankan untuk keamanan controller
        $this->middleware(['role:Client']);
    }

    /**
     * Tampilan Daftar Tiket (Index)
     */
    public function index()
    {
        // Pengecekan Permission Spatie
        Gate::authorize('ticket.view.own');

        $user = auth()->user();
        return Inertia::render('Client/Tickets/Index', [
            'tickets' => $this->ticketRepo->getMyTickets($user->id),
            'stats' => $this->ticketRepo->getStatsByRole('Client', $user)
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
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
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

        // Security Check: OPD harus sama
        if ($ticket->opd_id !== auth()->user()->opd_id) {
            abort(403, 'Anda hanya dapat melihat tiket milik instansi Anda.');
        }

        // Tentukan status mana saja yang membolehkan tombol konfirmasi muncul
        $canConfirmStatus = ['Menunggu Konfirmasi'];

        return Inertia::render('Client/Tickets/Show', [
            'ticket' => $ticket,
            'histories' => $this->ticketRepo->getTicketProgress($id),
            // Kirim variabel ini ke Vue agar tombol muncul hanya di status yang tepat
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

        // SECURITY: Cek kepemilikan
        if ($ticket->opd_id !== auth()->user()->opd_id) {
            abort(403);
        }

        // Konsisten: Gunakan daftar status yang sama dengan fungsi show
        $allowedStatuses = ['Menunggu Konfirmasi'];

        if (!in_array($ticket->status, $allowedStatuses)) {
            return back()->with('error', 'Tiket tidak dapat dikonfirmasi pada status saat ini.');
        }

        $this->ticketRepo->confirmByClient($id);

        return back()->with('success', 'Tiket telah berhasil dikonfirmasi dan dinyatakan Selesai.');
    }
}
