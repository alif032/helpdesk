<?php

namespace App\Http\Controllers\Katim;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Interfaces\TicketRepositoryInterface;
use Inertia\Inertia;
use App\Models\User;
use App\Models\Team;

class TicketController extends Controller
{
    protected $ticketRepo;

    public function __construct(TicketRepositoryInterface $ticketRepo)
    {
        $this->ticketRepo = $ticketRepo;
        $this->middleware(['role:Katim']);
    }

    /** Menampilkan semua tiket yang masuk ke Tim Katim */
    public function index()
    {
        $user = auth()->user();

        return Inertia::render('Katim/Tickets/Index', [
            'tickets' => $this->ticketRepo->getTicketsByTeam($user->team_id),
            'stats' => $this->ticketRepo->getStatsByRole('Katim', $user),
        ]);
    }

    /** Menampilkan detail tiket dan form validasi */
    public function show($id)
    {
        $ticket = $this->ticketRepo->getById($id);
        $user = auth()->user();

        // Security: Pastikan Katim hanya bisa akses tiket milik timnya
        if ($ticket->team_id !== $user->team_id) {
            abort(403, 'Tiket ini bukan milik tim Anda.');
        }

        return Inertia::render('Katim/Tickets/Show', [
            'ticket' => $ticket,
            'histories' => $this->ticketRepo->getTicketProgress($id),
            'teams' => Team::all(), // Untuk keperluan forward/oper ke tim lain jika salah
        ]);
    }

    /** Proses Validasi & Penentuan Prioritas (Assign ke Pool Teknisi) */
    public function process(Request $request, $id)
    {
        $validated = $request->validate([
            'priority' => 'required|in:low,medium,high',
            'note' => 'nullable|string|max:500',
        ]);

        $validated['team_id'] = auth()->user()->team_id;
        $this->ticketRepo->validateAndAssign($id, $validated);

        return redirect()->back()->with('success', 'Tiket berhasil divalidasi.');
    }

    /** Proses Pending Tiket (Jika ada kendala tertentu) */
    public function pending(Request $request, $id)
    {
        $request->validate(['reason' => 'required|string']);
        $this->ticketRepo->setPending($id, $request->reason);

        return redirect()->back()->with('warning', 'Status tiket diubah menjadi Pending.');
    }

    /** Mengalihkan tiket ke Tim lain (jika salah kategori aduan) */
    public function forwardTeam(Request $request, $id)
    {
        $request->validate([
            'new_team_id' => 'required|exists:teams,id',
            'reason' => 'required|string'
        ]);

        $this->ticketRepo->forwardToOtherTeam($id, $request->new_team_id, $request->reason);

        return redirect()->route('katim.tickets.index')->with('success', 'Tiket telah dialihkan ke tim lain.');
    }

    public function history()
    {
        return Inertia::render('Katim/Tickets/History', [
            'history_tickets' => $this->ticketRepo->getHistoryByTeam(auth()->user()->team_id)
        ]);
    }
}
