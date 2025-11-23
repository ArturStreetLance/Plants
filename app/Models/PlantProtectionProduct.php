<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PlantProtectionProduct extends Model
{
    protected $fillable = [
        'title',
        'dose',
    ];

    protected $casts = [
        'dose' => 'float',
    ];

    public function plants(): BelongsToMany
    {
        return $this->belongsToMany(Plant::class);
    }
}
