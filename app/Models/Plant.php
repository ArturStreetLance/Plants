<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Plant extends Model
{
    protected $fillable = [
        'title',
        'age',
        'plant_type_id',
    ];

    protected $casts = [
        'age' => 'integer',
    ];

    public function plantType(): BelongsTo
    {
        return $this->belongsTo(PlantType::class);
    }

    public function protectionProducts(): BelongsToMany
    {
        return $this->belongsToMany(PlantProtectionProduct::class);
    }
}
