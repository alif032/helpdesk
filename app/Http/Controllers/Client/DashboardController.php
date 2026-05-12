<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Repositories\Interfaces\TicketRepositoryInterface;
use Illuminate\Support\Facades\Gate;

class DashboardController extends Controller
{
    protected $ticketRepo;
    public function __construct(TicketRepositoryInterface $ticketRepo)
    {
        $this->ticketRepo = $ticketRepo;
        $this->middleware(['role:Client']);
    }

    public function index()
    {
        Gate::authorize('dashboard.view'); // Tambahkan permission check

        $user = auth()->user();
        return Inertia::render('Client/Dashboard', [
            'stats' => $this->ticketRepo->getStatsByRole('Client', $user),
            'recent_tickets' => $this->ticketRepo->getMyTickets($user->id)->take(5)
        ]);
    }
}

