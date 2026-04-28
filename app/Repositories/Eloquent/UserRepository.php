<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class UserRepository implements UserRepositoryInterface
{
    protected $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    // READ
    public function getAll()
    {
        return $this->user->latest()->get();
    }
    public function getById($id)
    {
        return $this->user->findOrFail($id);
    }
    public function getByRole($role)
    {
        // Menggunakan scope Spatie untuk mencari user berdasarkan role
        return $this->user->role($role)->get();
    }
    public function getTechniciansByTeam($teamId)
    {
        // Mengambil teknisi yang berada dalam satu tim dengan Katim tersebut
        return $this->user->role('Teknisi')->where('team_id', $teamId)->get();
    }

    // CREATE & UPDATE
    public function create(array $data, $role)
    {
        $data['password'] = Hash::make($data['password']);
        $user = $this->user->create($data); // Buat user dulu
        $user->assignRole($role); // Gunakan Spatie untuk menempelkan role

        return $user;
    }
    public function update($id, array $data)
    {
        $user = $this->getById($id);

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);
        return $user;
    }

    // DELETE (SOFT DELETE)
    public function delete($id)
    {
        $user = $this->getById($id);
        return $user->delete();
    }
    public function restore($id)
    {
        return $this->user->withTrashed()->findOrFail($id)->restore();
    }

    // ROLE
    public function assignRole($userId, $role)
    {
        $user = $this->getById($userId);

        // Menggunakan method Spatie (syncRoles akan menghapus role lama dan ganti yang baru)
        $user->syncRoles($role);

        return $user;
    }
}