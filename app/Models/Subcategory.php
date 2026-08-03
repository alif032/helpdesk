<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subcategory extends Model
{
    use HasFactory, SoftDeletes;
    

    protected $table = 'subcategories'; // Pastikan nama tabel benar

    protected $fillable = ['team_id', 'name']; // Penting untuk Mapping Otomatis

    public function team()
    {
        return $this->belongsTo(Team::class); // Sub ini milik Tim mana
    }
}
