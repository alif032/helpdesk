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

    /**
     * Menampilkan daftar user dan memfilter berdasarkan request.
     */
    public function index(Request $request)
    {
        $users = $this->userRepo->getFilteredUsers($request->all());

        return Inertia::render('Admin/ManagementUser/Index', [
            'users' => $users,
            'roles' => Role::all(),
            'opds'  => Opd::all(), 
            'teams' => \App\Models\Team::all(),
            'filters' => $request->only(['search', 'role', 'opd_id', 'team_id']),
        ]);
    }

    /**
     * Menyimpan pengguna baru ke dalam database.
     */
    public function store(Request $request)
    {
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

    /**
     * Memperbarui data pengguna berdasarkan ID.
     */
    public function update(Request $request, $id)
    {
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

        $this->userRepo->update($id, $data, $request->role);

        return redirect()->back()->with('message', 'Data berhasil diperbarui!');
    }

    /**
     * Menghapus data pengguna menggunakan soft delete.
     */
    public function destroy($id)
    {
        $this->userRepo->delete($id);
        return redirect()->back();
    }
}