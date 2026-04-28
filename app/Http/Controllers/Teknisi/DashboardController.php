<?php

namespace App\Http\Controllers\Teknisi;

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
        $this->middleware(['role:Teknisi']);
    }

    public function index()
    {
        $user = auth()->user();

        return Inertia::render('Teknisi/Dashboard', [
            // Statistik khusus untuk kinerja teknisi ini
            'stats' => $this->ticketRepo->getStatsByRole('Teknisi', $user),

            // Tiket yang sedang dikerjakan (Work In Progress)
            'my_tasks' => $this->ticketRepo->getMyWorkInProgress($user->id),

            // Antrean tiket tim yang belum ada teknisinya
            'available_pool' => $this->ticketRepo->getAvailableTasks($user->team_id)->take(5),

            'breadcrumbs' => [
                ['title' => 'Dashboard Teknisi', 'href' => route('teknisi.dashboard')],
            ],
        ]);
    }
}
