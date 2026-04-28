<?php

namespace App\Repositories\Interfaces;

interface UserRepositoryInterface
{
    // READ
    public function getAll(); // Ambil semua pengguna (untuk admin)
    public function getById($id); // Ambil pengguna berdasarkan ID (untuk admin)
    public function getByRole($role); // Ambil pengguna berdasarkan peran (untuk admin)
    public function getTechniciansByTeam($teamId); // Ambil teknisi berdasarkan ID tim (untuk katim)

    // CREATE & UPDATE
    public function create(array $data, $role); // Buat pengguna baru dengan peran tertentu (untuk admin)
    public function update($id, array $data); // Update informasi pengguna (untuk admin)

    // DELETE
    public function delete($id);       // soft delete
    public function restore($id);      // restore

    // ROLE
    public function assignRole($userId, $role); // Menetapkan peran ke pengguna (untuk admin)
}