<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    use HasFactory, SoftDeletes;

    const STATUS_BARU = 'Baru';
    const STATUS_PROSES = 'Proses';
    const STATUS_PENDING = 'Pending';
    const STATUS_WAITING_CONFIRMATION = 'Menunggu Konfirmasi';
    const STATUS_SELESAI = 'Selesai';

    protected $table = 'tickets'; // Pastikan nama tabel benar

    protected $fillable = [
        'no_tiket',
        'user_id',
        'opd_id',
        'team_id',
        'technician_id',
        'subcategory_id',
        'title',
        'description',
        'attachment',
        'source',
        'priority',
        'status',
        'completed_at',
    ];

    // Casting agar Laravel mengenali ini sebagai objek Carbon (Tanggal)
    protected $casts = [
        'completed_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Di Laravel 10+ $dates sudah diganti ke $casts, tapi ini tetap aman
    protected $dates = [
        'deleted_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIP
    |--------------------------------------------------------------------------
    */

    /**
     * Relasi ke Subcategory
     */
    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Subcategory::class, 'subcategory_id');
    }

    /**
     * Relasi ke Ticket History (Audit Log)
     */
    public function histories(): HasMany
    {
        // Urutkan dari yang terbaru agar timeline muncul berurutan
        return $this->hasMany(TicketHistory::class)->orderBy('created_at', 'asc');
    }

    // --- RELASI YANG SUDAH ADA ---

    // Tiket dibuat oleh user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Tiket ditangani teknisi
    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    // Jika ada tabel team
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'team_id');
    }

    public function opd()
    {
        return $this->belongsTo(Opd::class, 'opd_id');
    }
}