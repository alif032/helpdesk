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
    // Variable untuk menampung repository
    protected $roleRepo;

    // Injeksi Interface ke dalam constructor
    public function __construct(RoleRepositoryInterface $roleRepo)
    {
        $this->roleRepo = $roleRepo;
        //menambahkan hak permission agar sesuai dengan hak permission yang dimiliki
        $this->middleware('permission:role.manage')->only([
            'index', 'store', 'storePermission', 'update', 'destroy', 'destroyPermission', 'restore'
        ]);
    }

    
    // MENAMPILKAN HALAMAN ROLE
    public function index()
    {
        return Inertia::render('Admin/RolePermission/Index', [
            //Mengirim semua data role dan permision ke repository
            'roles' => $this->roleRepo->getAllWithPermissions(),
            'permissions' => $this->roleRepo->getAllPermissions(),
        ]);
    }

    
    // MENYIMPAN ROLE BARU
    public function store(Request $request)
    {
        $request->validate([
            // Variable name wajib untuk diisi dan tidak boleh duplikat atau sama 
            'name' => 'required|unique:roles,name',

             // Input permission dikirim menjadi Array
            'permissions' => 'array',
            
            // Memvalidasi permission wajib sudah terdafatar di table 
            'permissions.*' => 'exists:permissions,name' 
        ]);

        // Memanggil fungsi create pada repository untuk mencocokan permission
        $this->roleRepo->create($request->all());
        // Membrikan Pop-up succes untuk user 
        return back()->with('success', 'Role baru berhasil ditambahkan!');
    }

    // MENYIMPAN PERMISSION BARU
    public function storePermission(Request $request)
    {
        $request->validate([
            // Name wajib diisi dan tidak boleh duplikat nama 
            'name' => 'required|unique:permissions,name',
            // Description wajib berupa texs string
            'description' => 'nullable|string'
        ]);
        // Memanggil fungsi CreatePermission
        $this->roleRepo->createPermission($request->all());
        // Mengembalikan User ke halaman sebelumnya dengan pop-up succes
        return back()->with('success', 'Permission berhasil ditambahkan!');
    }


    // MEMPERBAHARUI DATA ROLE (UBAH ROLE/PERMISISON)
    public function update(Request $request, $id)
    {
        // Mencari data role sesuai ID
        $role = \Spatie\Permission\Models\Role::findOrFail($id);

        // Proteksi: Hanya blokir jika nama role diubah pada role Admin/Super-admin
        if (($id == 1 || $role->name === 'Admin') && $request->name !== $role->name) {
            // Maka akan memberikan pop-up error khusus 
            return back()->withErrors(['message' => 'Role Admin adalah sistem inti dan tidak boleh diubah.']);
        }
        
        // VALIDASI INPUT DATA BARU ROLE
        $request->validate([
            'name' => 'required|unique:roles,name,' . $id,
            'description' => 'nullable|string',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,name'
        ]);

        // Memanggil repository untuk update
        $this->roleRepo->update($id, $request->all());
        return back()->with('success', 'Berhasil memperbarui Role!');
    }
    
    // MENGHAPUS FUNGSI ROLE MENGGUNAKAN SOFTDELETE
    public function destroy($id)
    {
        // Menghapus data sesuai ID
        $success = $this->roleRepo->delete($id);

        // Proses gagal jika menghapus role admin
        if (!$success) {
            return back()->withErrors(['message' => 'Role Admin tidak bisa dihapus!']);
        }

        return back()->with('success', 'Role berhasil dihapus');
    }

    // MENGHAPUS HAK AKSES PERMISSION
    public function destroyPermission($id)
    {
        // Mengambil fungsi delete permission dari repository berdasarkan ID
        $success = $this->roleRepo->deletePermission($id);

        // Jika gagal dihapus langsung kembali tanpa pesan
        if (!$success) {
            return back();
        }

        return back()->with('success', 'Izin berhasil dihapus');
    }

    // MEMULIHKAN DATA ROLE SETELAH SOFDELETE
    public function restore($id)
    {
        // Memanggil fungsi restore yang sempat terhapus
        $this->roleRepo->restore($id);
        
        return back()->with('success', 'Role berhasil dipulihkan.');
    }

    // LOGIKA APAKAH TEKNISI/KATIM PUNYA IZIN PERMISSION
    public function checkAccessLogic()
    {
        $user = Auth::user(); // ambil data user yang sedang aktif

        //Melihat apkaah role seabgai Teknisi/Katim
        if ($user->hasRole(['Teknisi', 'Katim'])) {
            
            // Jika role cocok maka akan periksa apakah hak permission sesuai
            if ($user->can('view-ticket') || $user->can('close-ticket')) {
                // jika sesuai maka diizinkan
                return response()->json(['status' => 'success', 'message' => 'Akses diizinkan']);
            }
            
            // jika tidak sesuai muncul pesan error/forbiden
            return response()->json(['status' => 'error', 'message' => 'Akses ditolak: Tidak memiliki izin yang sesuai'], 403);
        }
        // jika tidak sesuai login akan forbiden/error
        return response()->json(['status' => 'error', 'message' => 'Akses ditolak: Role tidak valid'], 403);
    }
}