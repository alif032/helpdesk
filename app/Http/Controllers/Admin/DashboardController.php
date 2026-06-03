<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\TicketRepositoryInterface;
use App\Models\Ticket; // Ditambahkan untuk mengambil data dari tabel Ticket secara langsung
use Inertia\Inertia;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    // Konsisten menggunakan nama property yang didefinisikan
    protected $ticketRepository;

    public function __construct(TicketRepositoryInterface $ticketRepository)
    {
        $this->ticketRepository = $ticketRepository;
        $this->middleware('permission:dashboard.view')->only('index');
    }

    public function index(Request $request)
    {
        // Inisialisasi data grafik
        $chartData = [
            'categories' => [],
            'data'       => [],
        ];

        // Ambil tahun dari dropdown, jika kosong otomatis pakai tahun sekarang
        $tahunDipilih = $request->input('year', date('Y'));

        // Loop 1 sampai 12 (Januari sampai Desember)
        for ($m = 1; $m <= 12; $m++) {
            // Gunakan Carbon secara langsung karena sudah di-import di atas
            $date = Carbon::createFromDate($tahunDipilih, $m, 1);
            
            $chartData['categories'][] = $date->format('M'); 
            
            $ticketCount = Ticket::whereMonth('created_at', $m)
                ->whereYear('created_at', $tahunDipilih)
                ->count();
                
            $chartData['data'][] = $ticketCount;
        }

        // Mengambil data untuk tabel "Tiket yang Membutuhkan Perhatian"
        // Hanya menarik data tiket dengan prioritas 'Tinggi' atau 'High'
        $urgentTickets = Ticket::where(function($query) {
            $query->where('priority', 'Tinggi')
                  ->orWhere('priority', 'High')
                  ->orWhere('priority', 'urgent');
        })
        ->orderBy('updated_at', 'desc')
        ->paginate(5);

        // Pastikan memanggil $this->ticketRepository (sesuai nama di constructor)
        return Inertia::render('Admin/Dashboard', [
            'stats'         => $this->ticketRepository->getStatsByRole('Admin', auth()->user()),
            'chartData'     => $chartData, // Mengirimkan data grafik ke frontend
            'urgentTickets' => $urgentTickets, // Mengirimkan data tabel ke frontend
        ]);
    }
}