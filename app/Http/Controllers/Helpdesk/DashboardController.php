<?php

namespace App\Http\Controllers\Helpdesk;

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
        $this->middleware(['role:Helpdesk']);
    }

    public function index()
    {
        Gate::authorize('dashboard.view');

        $user = auth()->user();

        return Inertia::render('Helpdesk/Dashboard', [
            'stats' => $this->ticketRepo->getStatsByRole('Helpdesk', $user),
            // Memuat relasi subcategory dan opd agar pengisian kolom metadata aman dan lengkap
            'recent_inputs' => $this->ticketRepo->getMyTickets($user->id)
                ->load(['subcategory', 'opd'])
                ->take(5)
                ->values()
        ]);
    }
}
