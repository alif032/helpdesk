<?php

namespace App\Repositories\Interfaces;

interface RoleRepositoryInterface
{
    /**
     * Mengambil semua role beserta relasinya.
     */
    public function getAllWithPermissions();

    /**
     * Mengambil daftar semua permission untuk ditampilkan di UI.
     */
    public function getAllPermissions();

    /**
     * Menyimpan role baru beserta permission-nya.
     */
    public function create(array $data);

    /**
     * Memperbarui data role dan permission.
     */
    public function update(int $id, array $data);

    /**
     * Menghapus role menggunakan Soft Delete.
     */
    public function delete(int $id);

    /**
     * Memulihkan data role yang terhapus.
     */
    public function restore(int $id);

    /**
     * Menyimpan data permission baru.
     */
    public function createPermission(array $data);

    /**
     * Menghapus data permission.
     */
    public function deletePermission(int $id);
}