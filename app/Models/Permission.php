<?php

namespace App\Models;

use Spatie\Permission\Models\Permission as SpatiePermission;
use Illuminate\Database\Eloquent\SoftDeletes;

class Permission extends SpatiePermission
{
    use SoftDeletes;

    // Menentukan guard name default
    protected $guard_name = 'web';

    // Mengizinkan kolom untuk diisi secara massal
    protected $fillable = [
        'name',
        'guard_name',
        'description'
    ];
}