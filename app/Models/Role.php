<?php

namespace App\Models;

use Spatie\Permission\Models\Role as SpatieRole;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends SpatieRole
{
    use SoftDeletes;

    // Menentukan guard name default
    protected $guard_name = 'web';

    // Mengizinkan kolom untuk diisi secara massal
    protected $fillable = [
        'name',
        'guard_name',
        'description',
    ];
}