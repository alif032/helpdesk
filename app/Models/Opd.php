<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Opd extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'opds';

    protected $fillable = ['name', 'code', 'email', 'address', 'phone', 'is_active'];

    /**
     * Relasi ke User (Satu OPD dapat memiliki banyak User).
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }
}