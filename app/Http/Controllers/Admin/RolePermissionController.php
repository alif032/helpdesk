<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Interfaces\RoleRepositoryInterface;
use Spatie\Permission\Models\Permission;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class RolePermissionController extends Controller
{
    protected $roleRepo;

    // Injeksi Interface ke dalam constructor
    public function __construct(RoleRepositoryInterface $roleRepo)
    {
        $this->roleRepo = $roleRepo;
        $this->middleware('permission:role.manage')->only([
            'index', 'store', 'storePermission', 'update', 'destroy', 'destroyPermission', 'restore'
        ]);
    }

    /**
     * Menampilkan halaman manajemen role.
     */
    public function index()
    {
        return Inertia::render('Admin/RolePermission/Index', [
            'roles' => $this->roleRepo->getAllWithPermissions(),
            'permissions' => $this->roleRepo->getAllPermissions(),
        ]);
    }

    /**
     * Menyimpan role baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,name' 
        ]);

        $this->roleRepo->create($request->all());

        return back()->with('success', 'Role baru berhasil ditambahkan!');
    }

    /**
     * Menyimpan permission baru.
     */
    public function storePermission(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:permissions,name',
            'description' => 'nullable|string'
        ]);

        $this->roleRepo->createPermission($request->all());

        return back()->with('success', 'Permission berhasil ditambahkan!');
    }

    /**
     * Memperbarui data role.
     */
    public function update(Request $request, $id)
    {
        // Ambil data role saat ini
        $role = \Spatie\Permission\Models\Role::findOrFail($id);

        // Proteksi: Hanya blokir jika nama role diubah pada role Admin/Super-admin
        if (($id == 1 || $role->name === 'Admin') && $request->name !== $role->name) {
            return back()->withErrors(['message' => 'Role Admin adalah sistem inti dan tidak boleh diubah.']);
        }

        $request->validate([
            'name' => 'required|unique:roles,name,' . $id,
            'description' => 'nullable|string', // Menambahkan validasi untuk description
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,name'
        ]);

        // Memanggil repository untuk update
        $this->roleRepo->update($id, $request->all());

        return back()->with('success', 'Berhasil memperbarui Role!');
    }
    
    /**
     * Menghapus role (Soft Delete).
     */
    public function destroy($id)
    {
        $success = $this->roleRepo->delete($id);

        if (!$success) {
            return back()->withErrors(['message' => 'Role Admin tidak bisa dihapus!']);
        }

        return back()->with('success', 'Role berhasil dihapus');
    }

    /**
     * Menghapus permission secara spesifik.
     */
    public function destroyPermission($id)
    {
        $success = $this->roleRepo->deletePermission($id);

        if (!$success) {
            return back();
        }

        return back()->with('success', 'Izin berhasil dihapus');
    }

    /**
     * Memulihkan data role dari soft delete.
     */
    public function restore($id)
    {
        $this->roleRepo->restore($id);
        
        return back()->with('success', 'Role berhasil dipulihkan.');
    }

    /**
     * ALUR LOGIKA: Memeriksa apakah role "Teknisi" atau "Katim" memiliki izin (permission).
     */
    public function checkAccessLogic()
    {
        $user = Auth::user();

        // 1. Memeriksa apakah user saat ini memiliki salah satu role yang ditentukan
        if ($user->hasRole(['Teknisi', 'Katim'])) {
            
            // 2. Memeriksa izin hak akses spesifik untuk fitur tersebut
            if ($user->can('view-ticket') || $user->can('close-ticket')) {
                // Logika jika akses diizinkan
                return response()->json(['status' => 'success', 'message' => 'Akses diizinkan']);
            }

            return response()->json(['status' => 'error', 'message' => 'Akses ditolak: Tidak memiliki izin yang sesuai'], 403);
        }

        return response()->json(['status' => 'error', 'message' => 'Akses ditolak: Role tidak valid'], 403);
    }
}