<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasRoles, HasFactory, Notifiable, TwoFactorAuthenticatable, SoftDeletes;

    protected $fillable = [
        'name',      
        'email',
        'password',
        'opd_id',    // Foreign Key ke tabel OPD
        'team_id',   // Relasi ke Team
        'phone',     // Nomor Telepon
        'status',    // Status aktif/non-aktif
        // 'bidang',    // Bidang di OPD
    ];

    // Menggabungkan accessor tambahan untuk Vue/Inertia
    protected $appends = ['formatted_id', 'role_name', 'opd_display'];

    /**
     * Mengambil nama role pertama menggunakan package Spatie.
     */
    public function getRoleNameAttribute(): string 
    {
        return $this->getRoleNames()->first() ?: 'User';
    }

    /**
     * Membuat format ID unik berdasarkan role.
     */
    public function getFormattedIdAttribute(): string
    {
        $role = $this->role_name; 
        $prefixes = [
            'Admin'    => 'ADM',
            'Katim'    => 'KTM',
            'Teknisi'  => 'TKS',
            'Helpdesk' => 'HDP',
            'Client'   => 'CLT',
        ];
        $prefix = $prefixes[$role] ?? 'USR';
        return $prefix . '-' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Mengambil nama OPD dengan aman.
     */
    public function getOpdDisplayAttribute(): string
    {
        return $this->opd->name ?? '-';
    }

    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'user_id');
    }

    public function assignedTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'technician_id');
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'team_id');
    }

    public function opd(): BelongsTo
    {
        return $this->belongsTo(Opd::class, 'opd_id');
    }
}