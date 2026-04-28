<?php

namespace App\Http\Controllers\Client;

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

        $this->middleware(['role:Client']);
    }

    public function index()
    {
        $user = auth()->user();

        return Inertia::render('Client/Dashboard', [
            // Statistik OPD (Sudah benar mengirim objek $user)
            'stats' => $this->ticketRepo->getStatsByRole('Client', $user),
            
            // Ambil 5 tiket terbaru saja untuk tampilan dashboard (lebih ringan)
            // Gunakan take(5) agar dashboard tidak keberatan load data
            'recent_tickets' => $this->ticketRepo->getMyTickets($user->id)->take(5),
            
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'href' => route('client.dashboard')],
            ],
        ]);
    }
}

