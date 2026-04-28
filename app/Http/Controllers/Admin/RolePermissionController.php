<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Inertia\Inertia;

class RolePermissionController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/RolePermission', [
            'roles' => Role::with('permissions')->get(),
            'permissions' => Permission::all(),
        ]);
    }

    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'name' => 'required|unique:roles,name',
            'permissions' => 'array'
        ]);

        // 2. Buat Role baru (pastikan guard_name web)
        $role = Role::create([
            'name' => $request->name,
            'guard_name' => 'web'
        ]);

        // 3. Jika ada permission yang dipilih, langsung sinkronkan
        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        // 4. Kasih notifikasi sukses (opsional) dan kembali
        return back()->with('success', 'Role baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        // Cari role berdasarkan ID yang dikirim dari Vue
        $role = Role::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'permissions' => 'array'
        ]);

        $role->update(['name' => $request->name]);

        // Logic sync permission
        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return back();
    }
}
