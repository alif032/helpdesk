<?php

namespace App\Http\Controllers\Helpdesk;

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
        $this->middleware(['role:Helpdesk']);
    }

    public function index()
    {
        $user = auth()->user();

        return Inertia::render('Helpdesk/Dashboard', [
            // Statistik khusus untuk tiket yang dibuat oleh Helpdesk ini
            'stats' => $this->ticketRepo->getStatsByRole('Helpdesk', $user),

            // Menampilkan tiket terbaru yang diinput oleh helpdesk tersebut
            'recent_inputs' => $this->ticketRepo->getMyTickets($user->id)->take(5),

            'breadcrumbs' => [
                ['title' => 'Dashboard', 'href' => route('helpdesk.dashboard')],
            ],
        ]);
    }
}
