<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserRepository implements UserRepositoryInterface
{
    protected $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    // ==========================================
    // READ METHODS
    // ==========================================

    /**
     * Mengambil semua pengguna dengan relasi (Roles, OPD, Team).
     */
    public function getAll()
    {
        return $this->user->with(['roles', 'opd', 'team'])->latest()->get();
    }
    
    /**
     * Mengambil pengguna berdasarkan ID.
     */
    public function getById($id)
    {
        return $this->user->findOrFail($id);
    }
    
    /**
     * Mengambil pengguna berdasarkan role (menggunakan Spatie).
     */
    public function getByRole($role)
    {
        return $this->user->role($role)->get();
    }
    
    /**
     * Mengambil teknisi berdasarkan team_id.
     */
    public function getTechniciansByTeam($teamId)
    {
        return $this->user->role('Teknisi')->where('team_id', $teamId)->get();
    }

    /**
     * Mengambil pengguna berdasarkan OPD.
     */
    public function getByOpd($opdId)
    {
        return $this->user->where('opd_id', $opdId)->get();
    }
    
    /**
     * Mengambil pengguna berdasarkan tim.
     */
    public function getByTeam($teamId)
    {
        return $this->user->where('team_id', $teamId)->get();
    }

    // ==========================================
    // CREATE & UPDATE METHODS
    // ==========================================

    /**
     * Membuat pengguna baru dengan enkripsi password menggunakan Transaction DB.
     */
    public function create(array $data, $role)
    {
        return DB::transaction(function () use ($data, $role) {
            $data['password'] = Hash::make($data['password']);

            $user = $this->user->create($data); 
            $user->assignRole($role); 

            return $user;
        });
    }

    /**
     * Memperbarui data pengguna.
     */
    public function update($id, array $data, $role = null)
    {
        return DB::transaction(function () use ($id, $data, $role) {
            $user = $this->getById($id);

            // Periksa apakah password diubah
            if (isset($data['password']) && filled($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']); 
            }

            $user->update($data); 

            $roleToSync = $role ?? ($data['role'] ?? null);
            
            if ($roleToSync) {
                $user->syncRoles([$roleToSync]);
            }

            return $user;
        });
    }
    
    /**
     * Memperbarui password secara terpisah.
     */
    public function updatePassword($id, string $newPassword)
    {
        $user = $this->getById($id);
        
        return $user->update([
            'password' => Hash::make($newPassword)
        ]);
    }

    // ==========================================
    // DELETE & RESTORE METHODS
    // ==========================================

    /**
     * Menghapus pengguna (Soft Delete) dan mencegah penghapusan akun sendiri.
     */
    public function delete($id)
    {
        if (auth()->id() == $id) {
            throw new \Exception("Tidak bisa menghapus akun sendiri");
        }

        $user = $this->getById($id);
        
        return $user->delete();
    }

    /**
     * Mengembalikan (Restore) pengguna yang dihapus.
     */
    public function restore($id)
    {
        return $this->user->withTrashed()->findOrFail($id)->restore();
    }

    // ==========================================
    // ROLE METHODS
    // ==========================================

    /**
     * Menyinkronkan ulang role pengguna.
     */
    public function assignRole($userId, $role)
    {
        $user = $this->getById($userId);
        $user->syncRoles($role);

        return $user;
    }

    // ==========================================
    // FILTER, STATISTIK & VALIDASI METHODS
    // ==========================================

    /**
     * Filter data pengguna dengan Pagination.
     */
    public function getFilteredUsers($filters)
    {
        return $this->user->query()
            ->with(['roles', 'team', 'opd']) 
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($filters['role'] ?? null, function ($query, $role) {
                $query->role($role);
            })
            ->when($filters['opd_id'] ?? null, function ($query, $opdId) {
                $query->where('opd_id', $opdId);
            })
            ->when($filters['team_id'] ?? null, function ($query, $teamId) {
                $query->where('team_id', $teamId);
            })
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();
    }

    /**
     * Menghitung jumlah pengguna berdasarkan role.
     */
    public function countByRole()
    {
        return [
            'admin'    => $this->user->role('Admin')->count(), 
            'helpdesk' => $this->user->role('Helpdesk')->count(),
            'katim'    => $this->user->role('Katim')->count(),
            'teknisi'  => $this->user->role('Teknisi')->count(),
        ];
    }

    /**
     * Cek apakah OPD sudah memiliki akun atau belum.
     */
    public function existsByOpd($opdId)
    {
        return $this->user->where('opd_id', $opdId)->exists(); 
    }
}