<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Repositories\Interfaces\TicketRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    protected $ticketRepo;

    public function __construct(TicketRepositoryInterface $ticketRepo)
    {
        $this->ticketRepo = $ticketRepo;
        $this->middleware(['role:Teknisi']);
    }

    /** Menampilkan antrean tiket tim dan tiket yang sedang dikerjakan */
    public function index()
    {
        $user = Auth::user();

        return Inertia::render('Teknisi/Tickets/Index', [
            'available_tasks' => $this->ticketRepo->getAvailableTasks($user->team_id),
            'my_tasks' => $this->ticketRepo->getMyWorkInProgress($user->id),
        ]);
    }

    /** Detail Tiket & Form Penyelesaian */
    public function show($id)
    {
        $ticket = $this->ticketRepo->getById($id);
        $user = Auth::user();

        // Security: Teknisi hanya bisa lihat tiket timnya sendiri
        if ($ticket->team_id !== $user->team_id) {
            abort(403, 'Akses ditolak. Tiket ini milik tim lain.');
        }

        return Inertia::render('Teknisi/Tickets/Show', [
            'ticket' => $ticket,
            'histories' => $this->ticketRepo->getTicketProgress($id)
        ]);
    }

    /** Proses Claim Tiket (Ambil dari Pool Antrean) */
    public function claim($id)
    {
        try {
            $this->ticketRepo->claimTicket($id);
            return redirect()->back()->with('success', 'Tiket berhasil diklaim. Selamat bekerja!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /** Proses Menyelesaikan Pekerjaan (Selesai) */
    public function complete(Request $request, $id)
    {
        $ticket = $this->ticketRepo->getById($id);

        // Gunakan == agar lebih fleksibel dibanding === jika tipe data berbeda
        if ($ticket->technician_id != Auth::id()) {
            abort(403, 'Anda tidak berhak menyelesaikan tiket ini.');
        }

        $validated = $request->validate([
            'repair_note' => 'required|string|min:5', // Jangan terlalu panjang min-nya agar mudah testing
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Simpan file dan ambil path-nya
            $validated['image'] = $request->file('image')->store('tickets/proofs', 'public');
        }

        $this->ticketRepo->completeWork($id, $validated);

        // Redirect ke index teknisi
        return redirect()->route('teknisi.tickets.index')->with('success', 'Tiket telah diselesaikan.');
    }

    public function history()
    {
        $user = Auth::user();

        return Inertia::render('Teknisi/Tickets/History', [
            // Pastikan method ini ada di Repository kamu, 
            // atau gunakan query langsung untuk tiket status 'Selesai'
            'history_tickets' => $this->ticketRepo->getCompletedTicketsByUser($user->id)
        ]);
    }
}
