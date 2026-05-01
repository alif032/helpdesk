<?php

namespace App\Repositories\Interfaces;

interface UserRepositoryInterface
{
    // READ (Membaca data)
    public function getAll(); 
    public function getById($id); 
    public function getByRole($role); 
    public function getTechniciansByTeam($teamId); 
    public function getByOpd($opdId); 
    public function getByTeam($teamId); 

    // CREATE & UPDATE (Membuat dan mengubah data)
    public function create(array $data, $role); 
    public function update($id, array $data, string $role = null); 
    public function updatePassword($id, string $newPassword);

    // DELETE (Menghapus data)
    public function delete($id); 
    public function restore($id); 

    // ROLE (Manajemen hak akses)
    public function assignRole($userId, $role); 

    // FILTER & STATISTIK (Fitur tambahan)
    public function getFilteredUsers(array $filters); 
    public function countByRole(); 

    // VALIDASI
    public function existsByOpd($opdId); 
}