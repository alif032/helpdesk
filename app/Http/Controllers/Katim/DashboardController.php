<?php

namespace App\Http\Controllers\Katim;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Repositories\Interfaces\TicketRepositoryInterface;

class DashboardController extends Controller
{
    protected $ticketRepo;

    public function __construct(TicketRepositoryInterface $ticketRepo)
    {
        $this->ticketRepo = $ticketRepo;
        $this->middleware(['role:Katim']);
    }

    public function index()
    {
        $user = auth()->user();

        return Inertia::render('Katim/Dashboard', [
            // Statistik tiket berdasarkan tim yang dipimpin
            'stats' => $this->ticketRepo->getStatsByRole('Katim', $user),

            // Menampilkan tiket tim dengan relasi user (pelapor) dan technician (pengerja)
            'team_tickets' => $this->ticketRepo->getTicketsByTeam($user->team_id)
                ->load(['user', 'technician']) // Penting: load relasi agar UI rapi
                ->take(5),

            'breadcrumbs' => [
                ['title' => 'Dashboard Katim', 'href' => route('katim.dashboard')],
            ],
        ]);
    }
}
