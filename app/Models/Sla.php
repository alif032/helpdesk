<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sla extends Model
{
    use SoftDeletes;

    // Kolom yang dapat diisi secara massal
    protected $fillable = [
        'name', 
        'priority', 
        'response_time', 
        'resolution_time', 
        'auto_close_days', 
        'description'
    ];
}