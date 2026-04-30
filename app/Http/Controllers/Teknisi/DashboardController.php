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
            // Statistik performa teknisi individu
            'stats' => $this->ticketRepo->getStatsByRole('Teknisi', $user),

            // Tiket yang sedang dikerjakan oleh teknisi ini
            'my_tasks' => $this->ticketRepo->getMyWorkInProgress($user->id)
                ->load(['subcategory', 'user']), // Load data pelapor dan kategori

            // Antrean tiket tim yang siap diambil
            'available_pool' => $this->ticketRepo->getAvailableTasks($user->team_id)
                ->load(['subcategory', 'user']) // Penting agar nama kategori & pelapor tampil
                ->take(5),

            'breadcrumbs' => [
                ['title' => 'Dashboard Teknisi', 'href' => route('teknisi.dashboard')],
            ],
        ]);
    }
}
