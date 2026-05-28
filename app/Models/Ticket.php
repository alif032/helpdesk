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

    public const STATUS_BARU = 'baru';
    public const STATUS_PROSES = 'proses';
    public const STATUS_PENDING = 'pending';
    public const STATUS_WAITING_CONFIRMATION = 'Menunggu Konfirmasi';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_OVERDUE = 'Overdue'; 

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
        'deadline',
        'sla_deadline', //deadline umum dan deadline SLA teknisi
        'source_information_id',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
        'deleted_at' => 'datetime',
        'deadline' => 'datetime',
    ];

    // ... (Relasi tetap dipertahankan seperti semula)

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Subcategory::class, 'subcategory_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(TicketHistory::class)->orderBy('created_at', 'asc');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'team_id');
    }

    public function opd(): BelongsTo
    {
        return $this->belongsTo(Opd::class, 'opd_id');
    }

    public function source_information(): BelongsTo
    {
        return $this->belongsTo(SourceInformation::class, 'source_information_id');
    }
    public function slaConfig()
    {
        return $this->belongsTo(\App\Models\Sla::class, 'priority', 'priority');
    }
}