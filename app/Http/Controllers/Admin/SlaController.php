<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\SlaRepositoryInterface;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SlaController extends Controller
{
    protected $slaRepo;

    public function __construct(SlaRepositoryInterface $slaRepo)
    {
        // Menyimpan objek $slaRep untuk dipakai fungsi lain
        $this->slaRepo = $slaRepo;

        // Memasang Hak Akses Permission
        $this->middleware('permission:sla.manage')->only(['index', 'store']);
    }

    // MENAMPILKAN HALAMAN PENGATURAN SLA
    public function index()
    {
        return Inertia::render('Admin/PengaturanSLA/Index', [
            // Mengambil semua data dari database melalui repository
            'slas' => $this->slaRepo->getAll()
        ]);
    }

    // MENYIMPAN DAN PEMBARUAN DATA 
    public function store(Request $request)
    {
        $validated = $request->validate([
        'urgent_priority' => 'required|integer|min:1',
        'high_priority'   => 'required|integer|min:1',
        'medium_priority' => 'required|integer|min:1',
        'low_priority'    => 'required|integer|min:1',
        'auto_close'      => 'required|integer|min:1', 
    ]);

        // MENGIRIM DATA TERVALIDASI KE REPO
        $this->slaRepo->updateSettings($validated);

        return back()->with('success', 'Pengaturan SLA Berhasil Diperbarui!');
    }
}