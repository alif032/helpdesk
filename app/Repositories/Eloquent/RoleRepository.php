<?php

namespace App\Repositories\Eloquent;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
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
        // Tambahkan whereNull agar data 'terhapus' tidak muncul
        return Role::whereNull('deleted_at')
                   ->with('permissions')
                   ->get();
    }

    /**
     * Mengambil daftar semua permission untuk ditampilkan di UI.
     */
    public function getAllPermissions()
    {
        // Tambahkan whereNull agar data 'terhapus' tidak muncul
        return Permission::whereNull('deleted_at')->get();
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
            // Tambahkan whereNull agar tidak mengedit data yang sudah di-softdelete
            $role = Role::whereNull('deleted_at')->findOrFail($id);

            $role->update([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
            ]);

            $role->syncPermissions($data['permissions'] ?? []);
            $role->touch();

            app(PermissionRegistrar::class)->forgetCachedPermissions();

            return $role;
        });
    }

    /**
     * Hapus role (Soft Delete).
     */
    public function delete(int $id)
    {
        // Hanya hapus jika data memang masih aktif (belum deleted_at)
        $role = Role::whereNull('deleted_at')->findOrFail($id);
        
        if ($role->name === 'Admin') return false;

        return $role->update(['deleted_at' => now()]);
    }

    /**
     * Mengembalikan data role dari tong sampah.
     */
    public function restore(int $id)
    {
        // Cari data yang deleted_at-nya TIDAK null, lalu set jadi null lagi
        $role = Role::whereNotNull('deleted_at')->findOrFail($id);
        return $role->update(['deleted_at' => null]);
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
            /** @var \Spatie\Permission\Models\Permission $permission */
            $permission = Permission::find($id);

            if ($permission) {
                // JANGAN PAKAI $permission->delete() jika ingin Soft Delete manual
                $permission->update(['deleted_at' => now()]);

                app(PermissionRegistrar::class)->forgetCachedPermissions();
                return true;
            }
            return false;
        });
    }
}