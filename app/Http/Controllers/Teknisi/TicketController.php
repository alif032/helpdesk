<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Repositories\Interfaces\TicketRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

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
        Gate::authorize('ticket.handle.team');

        $user = Auth::user();

        return Inertia::render('Teknisi/Tickets/Index', [
            'available_tasks' => $this->ticketRepo->getAvailableTasks($user->team_id),
        ]);
    }

    /** Menampilkan pekerjaan yang sedang dipegang oleh teknisi (Tugas Saya) */
    public function myTasks()
    {
        Gate::authorize('ticket.start_working');

        $user = Auth::user();

        return Inertia::render('Teknisi/Tickets/MyTask', [
            'my_tasks' => $this->ticketRepo->getMyWorkInProgress($user->id),
            'waiting_tasks' => $this->ticketRepo->getMyWaitingConfirmationTasks($user->id),
        ]);
    }

    /** Detail Tiket & Form Penyelesaian */
    public function show($id)
    {
        Gate::authorize('ticket.handle.team');

        $ticket = $this->ticketRepo->getById($id);
        $user = Auth::user();

        if ($ticket->team_id !== $user->team_id) {
            abort(403, 'Akses ditolak. Tiket ini milik tim lain.');
        }

        // Ambil teknisi lain dalam tim yang sama untuk fitur lempar tugas
        $teamTechnicians = User::role('Teknisi')
            ->where('team_id', $user->team_id)
            ->where('id', '!=', $user->id) // Kecuali teknisi yang sedang login
            ->get();

        return Inertia::render('Teknisi/Tickets/Show', [
            'ticket' => $ticket,
            'histories' => $this->ticketRepo->getTicketProgress($id),
            'technicians' => $teamTechnicians, // <-- Kirim ke Vue
        ]);
    }

    /** Proses Claim Tiket (Ambil dari Pool Antrean) */
    public function claim($id)
    {
        Gate::authorize('ticket.start_working');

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
        Gate::authorize('ticket.complete');

        $ticket = $this->ticketRepo->getById($id);

        if ($ticket->technician_id != Auth::id()) {
            abort(403, 'Anda tidak berhak menyelesaikan tiket ini.');
        }

        $validated = $request->validate([
            'repair_note' => 'required|string|min:5',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image');
        }

        $this->ticketRepo->completeWork($id, $validated);

        return redirect()->route('teknisi.tickets.index')->with('success', 'Tiket telah diselesaikan.');
    }

    /** Riwayat Tiket Selesai */
    public function history()
    {
        Gate::authorize('ticket.view.history');

        $user = Auth::user();
        return Inertia::render('Teknisi/Tickets/History', [
            'history_tickets' => $this->ticketRepo->getCompletedTicketsByUser($user->id)
        ]);
    }

    /** Proses Melempar/Mengoper Tugas ke Teknisi Lain */
    public function handover(Request $request, $id)
    {
        Gate::authorize('ticket.handover_task');

        $ticket = $this->ticketRepo->getById($id);

        // Validasi pengaman: Pastikan yang melempar adalah teknisi yang saat ini memegang tiket tersebut
        if ($ticket->technician_id != Auth::id()) {
            abort(403, 'Anda tidak berhak mengoper tiket ini.');
        }

        $validated = $request->validate([
            'new_technician_id' => 'required|exists:users,id',
            'reason' => 'required|string|min:5',
        ], [
            'new_technician_id.required' => 'Teknisi tujuan harus dipilih.',
            'reason.required' => 'Alasan pengalihan tugas wajib diisi.',
            'reason.min' => 'Alasan atau catatan progres minimal 5 karakter.'
        ]);

        $this->ticketRepo->handoverTicket($id, $validated);

        // Setelah berhasil dioper, redirect ke halaman utama antrean tugas teknisi
        return redirect()->route('teknisi.tickets.index')->with('success', 'Tugas berhasil dioper ke rekan tim Anda.');
    }

    /** Download Bukti/Laporan Pekerjaan */
    public function download($id)
    {
        Gate::authorize('ticket.download_report');

        // Logika download report bisa diimplementasikan di sini atau di Repository
        // Contoh: return $this->ticketRepo->generatePdf($id);
    }
}
