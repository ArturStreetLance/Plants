<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlantType extends Model
{
    protected $fillable = [
        'title',
    ];

    public function plants(): HasMany
    {
        return $this->hasMany(Plant::class);
    }
}
