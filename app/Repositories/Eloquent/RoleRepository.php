<?php

namespace App\Repositories\Eloquent;

use App\Models\Role;
use App\Models\Permission;
use App\Repositories\Interfaces\RoleRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

class RoleRepository implements RoleRepositoryInterface
{
    /**
     * Mengambil semua role beserta hak aksesnya (Eager Loading).
     */
    public function getAllWithPermissions()
    {
        return Role::with('permissions')->get();
    }

    /**
     * Mengambil daftar semua permission untuk ditampilkan di UI.
     */
    public function getAllPermissions()
    {
        return Permission::all();
    }

    /**
     * Simpan role baru ke dalam database dengan transaksi.
     */
    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $role = Role::create([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
            ]);

            // Sinkronisasi permission ke role jika ada
            if (isset($data['permissions'])) {
                $role->syncPermissions($data['permissions']);
            }

            return $role;
        });
    }

    /**
     * Memperbarui data role dan permissions.
     */
    public function update(int $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $role = Role::findOrFail($id);

            $role->update([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
            ]);

            // Sinkronisasi permission
            $role->syncPermissions($data['permissions'] ?? []);
            $role->touch();

            // Hapus cache permission agar perubahan langsung aktif di sistem
            app(PermissionRegistrar::class)->forgetCachedPermissions();

            return $role;
        });
    }

    /**
     * Hapus role (Soft Delete).
     */
    public function delete(int $id)
    {
        $role = Role::findOrFail($id);

        // Proteksi agar role Admin utama tidak terhapus
        if ($role->name === 'Admin') {
            return false;
        }

        return $role->delete();
    }

    /**
     * Mengembalikan data role dari tong sampah.
     */
    public function restore(int $id)
    {
        return Role::withTrashed()->findOrFail($id)->restore();
    }

    /**
     * Membuat permission baru ke dalam database.
     */
    public function createPermission(array $data)
    {
        return DB::transaction(function () use ($data) {
            return Permission::create([
                'name'        => $data['name'],
                'description' => $data['description'] ?? null,
                'guard_name'  => 'web'
            ]);
        });
    }

    /**
     * Menghapus permission dan relasi di tabel pivot.
     */
    public function deletePermission(int $id)
    {
        return DB::transaction(function () use ($id) {
            $permission = Permission::find($id);

            if ($permission) {
                // Hapus relasi di tabel pivot agar tidak terjadi error foreign key
                $permission->roles()->detach();
                $permission->delete();

                // Bersihkan cache
                app(PermissionRegistrar::class)->forgetCachedPermissions();
                return true;
            }

            return false;
        });
    }
}