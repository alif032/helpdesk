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

        // Pastikan hanya role Client yang bisa masuk ke sini
        $this->middleware(['role:Client']);
    }

    /**
     * Tampilan Daftar Tiket (Index)
     */
    public function index()
    {
        $user = auth()->user(); // Ambil objek lengkap

        return Inertia::render('Client/Tickets/Index', [
            'tickets' => $this->ticketRepo->getMyTickets($user->id),
            'stats' => $this->ticketRepo->getStatsByRole('Client', $user),

            'breadcrumbs' => [
                ['title' => 'Dashboard', 'href' => route('client.dashboard')],
                ['title' => 'Riwayat Tiket', 'href' => route('client.tickets.index')],
            ],
        ]);
    }

    /**
     * Form Tambah Aduan (Create)
     */
    public function create()
    {
        $this->authorize('ticket.create');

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
        $this->authorize('ticket.create');

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'subcategory_id' => 'required|exists:subcategories,id',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        // Masukkan user_id pelapor ke array data
        $validated['user_id'] = Auth::id();

        if ($request->hasFile('attachment')) {
            $validated['attachment'] = $request->file('attachment')->store('tickets/attachments', 'public');
        }

        $this->ticketRepo->create($validated, 'Client');

        // Redirect menggunakan path manual atau helper route Laravel (tetap aman)
        return redirect('/client/tickets')->with('success', 'Laporan berhasil dibuat.');
    }

    /**
     * Detail Tiket & Timeline (Show)
     */
    public function show($id)
    {
        // Gunakan Repo agar logic relasi (opd, subcategory, histories) terpusat di satu tempat
        $ticket = $this->ticketRepo->getById($id);

        // Security: Pastikan client hanya bisa lihat tiket dari OPD-nya sendiri
        if ($ticket->opd_id !== auth()->user()->opd_id) {
            abort(403);
        }

        return Inertia::render('Client/Tickets/Show', [
            'ticket' => $ticket,
            'histories' => $this->ticketRepo->getTicketProgress($id)
        ]);
    }

    /**
     * Konfirmasi Selesai (Confirm)
     */
    public function confirm($id)
    {
        $ticket = $this->ticketRepo->getById($id);

        // SECURITY: Hanya pemilik tiket yang boleh konfirmasi
        if ($ticket->user_id !== Auth::id()) {
            abort(403);
        }

        // --- PERBAIKAN DI SINI ---
        // Izinkan konfirmasi jika statusnya 'Menunggu Konfirmasi' ATAU 'Selesai'
        $allowedStatuses = ['Menunggu Konfirmasi', 'Selesai'];

        if (!in_array($ticket->status, $allowedStatuses)) {
            return back()->with('error', 'Tiket belum bisa dikonfirmasi karena teknisi belum menyelesaikan pekerjaan.');
        }
        // -------------------------

        $this->ticketRepo->confirmByClient($id);

        return back()->with('success', 'Terima kasih! Tiket telah ditutup dan dinyatakan Selesai.');
    }
}
