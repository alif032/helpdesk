<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SourceInformation extends Model
{
    use SoftDeletes;

    protected $table = 'source_information';

    protected $fillable = [
        'name',
        'description'
    ];

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'source_information_id');
    }
}
