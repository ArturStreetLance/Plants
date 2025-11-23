<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlantResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'age' => $this->age,
            'plant_type' => new PlantTypeResource($this->whenLoaded('plantType')),
            'protection_products' => PlantProtectionProductResource::collection($this->whenLoaded('protectionProducts')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
