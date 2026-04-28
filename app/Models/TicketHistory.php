<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TicketHistory extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ticket_histories'; // Pastikan nama tabel benar

    /**
     * Kolom yang boleh diisi secara massal.
     * Ini harus sesuai dengan yang kita panggil di Repository tadi.
     */
    protected $fillable = [
        'ticket_id',
        'user_id',   
        'status',    
        'note',      
        'image',
    ];

    /**
     * Relasi ke Tiket (Satu history dimiliki oleh satu tiket)
     */
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    /**
     * Relasi ke User (Satu history dicatat oleh satu user)
     * Penting untuk menampilkan: "Divalidasi oleh: [Nama Katim]"
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFormattedStatusAttribute(): string
    {
        return match ($this->status) {
            Ticket::STATUS_BARU    => 'Laporan Terkirim',
            Ticket::STATUS_PROSES  => 'Laporan Diteruskan ke Tim Teknisi',
            Ticket::STATUS_PENDING => 'Laporan Ditunda (Pending)',
            Ticket::STATUS_SELESAI => 'Laporan Telah Selesai Dikerjakan',
            default => $this->status,
        };
    }

    // Pastikan Accessor ini ikut terkirim ke Inertia
    protected $appends = ['formatted_status'];
}