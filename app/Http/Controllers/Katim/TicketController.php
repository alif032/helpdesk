<?php

namespace App\Http\Controllers\Katim;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Interfaces\TicketRepositoryInterface;
use Inertia\Inertia;
use App\Models\User;
use App\Models\Team;
use Illuminate\Support\Facades\Gate;

class TicketController extends Controller
{
    protected $ticketRepo;

    public function __construct(TicketRepositoryInterface $ticketRepo)
    {
        $this->ticketRepo = $ticketRepo;
        $this->middleware(['role:Katim']);
    }

    public function index()
    {
        Gate::authorize('ticket.handle.team');
        $user = auth()->user();

        return Inertia::render('Katim/Tickets/Index', [
            'tickets' => $this->ticketRepo->getTicketsByTeam($user->team_id),
            'stats' => $this->ticketRepo->getStatsByRole('Katim', $user),
        ]);
    }

    public function show($id)
    {
        Gate::authorize('ticket.handle.team');
        $ticket = $this->ticketRepo->getById($id);
        $user = auth()->user();

        if ($ticket->team_id !== $user->team_id) {
            abort(403, 'Tiket ini bukan milik tim Anda.');
        }

        return Inertia::render('Katim/Tickets/Show', [
            'ticket' => $ticket,
            'histories' => $this->ticketRepo->getTicketProgress($id),
            'teams' => Team::where('id', '!=', $user->team_id)->get(), // Tim lain untuk forward
            'technicians' => User::role('Teknisi')->where('team_id', $user->team_id)->get() // Teknisi di timnya
        ]);
    }

    public function process(Request $request, $id)
    {
        Gate::authorize('ticket.handle.team');

        $validated = $request->validate([
            'priority' => 'required|in:low,medium,high',
            'note' => 'nullable|string|max:500',
        ]);

        $this->ticketRepo->validateAndAssign($id, $validated);
        return redirect()->route('katim.tickets.index')->with('success', 'Tiket berhasil divalidasi dan masuk ke pool teknisi.');
    }

    public function pending(Request $request, $id)
    {
        Gate::authorize('ticket.set_pending');
        $request->validate(['reason' => 'required|string']);

        $this->ticketRepo->setPending($id, $request->reason);
        return back()->with('warning', 'Status tiket diubah menjadi Pending.');
    }

    public function forwardOtherTeam(Request $request, $id)
    {
        Gate::authorize('ticket.forward_otherteam');

        $request->validate([
            'new_team_id' => 'required|exists:teams,id',
            'reason' => 'required|string'
        ]);

        $this->ticketRepo->forwardToOtherTeam($id, $request->new_team_id, $request->reason);
        return redirect()->route('katim.tickets.index')->with('success', 'Tiket telah dialihkan ke tim lain.');
    }

    public function delegate(Request $request, $id)
    {
        Gate::authorize('ticket.forward_technician');

        $request->validate([
            'technician_id' => 'required|exists:users,id',
            'priority' => 'required|in:low,medium,high',
            'note' => 'nullable|string'
        ]);

        // Fungsi ini harus ada di Repository untuk langsung mengunci teknisi
        $this->ticketRepo->delegateToTechnician($id, $request->technician_id, $request->priority, $request->note);

        return redirect()->route('katim.tickets.index')->with('success', 'Tiket berhasil didelegasikan ke teknisi.');
    }

    public function history()
    {
        Gate::authorize('ticket.view.history');
        return Inertia::render('Katim/Tickets/History', [
            'history_tickets' => $this->ticketRepo->getHistoryByTeam(auth()->user()->team_id)
        ]);
    }
}
