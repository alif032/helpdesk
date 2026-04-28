<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\TicketRepositoryInterface;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TicketController extends Controller
{
    // Deklarasikan properti repository
    protected $ticketRepository;

    // menambhakan Constructor untuk menghubungkan Interface ke Controller
    // Ini yang membuat $this->ticketRepository->getAll() bisa jalan
    public function __construct(TicketRepositoryInterface $ticketRepository)
    {
        $this->ticketRepository = $ticketRepository;
    }

    // Kode index Anda tetap sama, sekarang sudah bisa mengenal $this->ticketRepository
    public function monitoring()
    {
        return Inertia::render('Admin/Monitoring', [
            'tickets' => $this->ticketRepository->getAll() 
        ]);
    }
}