<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\TicketRepositoryInterface;
use Inertia\Inertia;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // 1. Konsisten menggunakan nama property yang didefinisikan
    protected $ticketRepository;

    public function __construct(TicketRepositoryInterface $ticketRepository)
    {
        $this->ticketRepository = $ticketRepository;
    }

    public function index()
    {
        // 2. Perbaikan cara pengiriman data ke Inertia (menggunakan key => value)
        // 3. Pastikan memanggil $this->ticketRepository (sesuai nama di constructor)
        return Inertia::render('Admin/Dashboard', [
            'stats' => $this->ticketRepository->getStatsByRole('Admin',  auth()->user()),
            'urgentTickets' => $this->ticketRepository->getUrgentTickets(5),
        ]);
    }
}