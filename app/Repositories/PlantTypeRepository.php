<?php

namespace App\Repositories;

use App\Models\PlantType;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PlantTypeRepository implements PlantTypeRepositoryInterface
{
    public function all(): Collection
    {
        return PlantType::all();
    }

    public function find(int $id): ?PlantType
    {
        return PlantType::find($id);
    }

    public function create(array $data): PlantType
    {
        return PlantType::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $plantType = $this->find($id);
        
        if (!$plantType) {
            throw new ModelNotFoundException("PlantType with ID {$id} not found.");
        }

        return $plantType->update($data);
    }

    public function delete(int $id): bool
    {
        $plantType = $this->find($id);
        
        if (!$plantType) {
            throw new ModelNotFoundException("PlantType with ID {$id} not found.");
        }

        return $plantType->delete();
    }
}
