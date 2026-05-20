<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Opd; 
use App\Repositories\Interfaces\UserRepositoryInterface;
use Spatie\Permission\Models\Role;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    protected $userRepo;

    public function __construct(UserRepositoryInterface $userRepo)
    {
        $this->userRepo = $userRepo; // Injeksi Repository
        $this->middleware('permission:user.manage')->only(['index', 'store', 'update', 'destroy']);
    }

   // MENAMPILKAN DAFTAR USER SERTA FILTER BERDASARKAN REQUEST
    public function index(Request $request)
    {
        //Mengambil data yang sudah di saring sesuai parameter  pencarian/filter
        $users = $this->userRepo->getFilteredUsers($request->all());

        // Merender  dan membuka halaman vue managementUser (ADMIN)
        return Inertia::render('Admin/ManagementUser/Index', [
            'users' => $users,
            'roles' => Role::all(),
            'opds'  => Opd::all(), 
            'teams' => \App\Models\Team::all(),
            'filters' => $request->only(['search', 'role', 'opd_id', 'team_id']),
        ]);
    }

    //MENYIMPAN DATA PENGGUNA BARU KEDALAM DATABASE
    public function store(Request $request)
    {
        //Memvalidasi data input dari form tambah user sebelum diproses oleh database
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required',
            'role'     => 'required', 
            'opd_id'   => 'required', 
        ]);

        // Saring data hanya yang sesuai dengan fillable User (hindari error 'role')
        $data = $request->only(['name', 'email', 'password', 'opd_id', 'status', 'bidang']);

        // Pastikan field bidang kosong jika bukan role Teknisi/Katim
        if ($request->role !== 'Teknisi' && $request->role !== 'Katim') {
            $data['bidang'] = null;
        }

        $this->userRepo->create($data, $request->role);

        return redirect()->back()->with('success', 'User berhasil ditambahkan');
    }

    //MEMPERBAHARUI DATA PENGGUNA BERDASARKAN ID
    public function update(Request $request, $id)
    {
        //Memvalidasi indut data from edit user sebelum diproses pembaruan data
        $request->validate([
            'name'   => 'required',
            'email'  => 'required|email|unique:users,email,'.$id,
            'role'   => 'required',
            'opd_id' => 'required',
        ]);
        
        // Saring data hanya yang sesuai dengan fillable User
        $data = $request->only(['name', 'email', 'password', 'opd_id', 'status', 'bidang']);

        // Kosongkan bidang jika role berubah dari teknisi
        if ($request->role !== 'Teknisi' && $request->role !== 'Katim') {
            $data['bidang'] = null;
        }

        //Memanggil fungsi upadte pada repository sesuai ID
        $this->userRepo->update($id, $data, $request->role);

        return redirect()->back()->with('message', 'Data berhasil diperbarui!');
    }

   //FUNGSI HAPUS DATA MENGGUNAKAN SOFTDELETE
    public function destroy($id)
    {
        //Menghapus data berdasarkan ID
        $this->userRepo->delete($id);

        //kembali ke halaman sebelumnya jika succes
        return redirect()->back();
    }
}