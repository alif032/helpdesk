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
     * Relasi ke User (1 OPD bisa punya banyak User)
     */

    public function users()
    {
        return $this->hasMany(User::class);
    }
}