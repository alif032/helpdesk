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
            // Statistik tiket yang diinput oleh helpdesk ini
            'stats' => $this->ticketRepo->getStatsByRole('Helpdesk', $user),

            // Menampilkan 5 tiket terakhir untuk pemantauan cepat
            'recent_inputs' => $this->ticketRepo->getMyTickets($user->id)
                ->load('subcategory')
                ->take(5),

            'breadcrumbs' => [
                ['title' => 'Dashboard', 'href' => route('helpdesk.dashboard')],
            ],
        ]);
    }
}
