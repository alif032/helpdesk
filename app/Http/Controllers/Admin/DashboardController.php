<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\TicketRepositoryInterface;
use App\Models\Ticket; // Ditambahkan untuk mengambil data dari tabel Ticket secara langsung
use Inertia\Inertia;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // 1. Konsisten menggunakan nama property yang didefinisikan
    protected $ticketRepository;

    public function __construct(TicketRepositoryInterface $ticketRepository)
    {
        $this->ticketRepository = $ticketRepository;
        $this->middleware('permission:dashboard.view')->only('index');
    }

    public function index()
    {
        // 1. Inisialisasi data grafik
        $chartData = [
            'categories' => [],
            'data'       => [],
        ];

        // 2. Loop untuk mengambil data tiket per bulan (7 bulan terakhir)
        for ($i = 6; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            
            // Mengambil nama bulan (contoh: Sep, Oct, Nov, dst.) untuk label X-axis
            $chartData['categories'][] = $month->format('M'); 
            
            // Menghitung total tiket berdasarkan bulan dan tahun
            $ticketCount = Ticket::whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->count();
                
            $chartData['data'][] = $ticketCount;
        }

        // 3. Mengambil data untuk tabel "Tiket yang Membutuhkan Perhatian"
        // Hanya menarik data tiket dengan prioritas 'Tinggi' atau 'High'
        $urgentTickets = Ticket::where(function($query) {
            $query->where('priority', 'Tinggi')
                  ->orWhere('priority', 'High');
        })
        ->orderBy('updated_at', 'desc')
        ->paginate(5);

        // Perbaikan cara pengiriman data ke Inertia (menggunakan key => value)
        // Pastikan memanggil $this->ticketRepository (sesuai nama di constructor)
        return Inertia::render('Admin/Dashboard', [
            'stats'         => $this->ticketRepository->getStatsByRole('Admin', auth()->user()),
            'chartData'     => $chartData, // Mengirimkan data grafik ke frontend
            'urgentTickets' => $urgentTickets, // Mengirimkan data tabel ke frontend
        ]);
    }
}