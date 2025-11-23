<?php

namespace App\Repositories;

use App\Models\Plant;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

class PlantRepository implements PlantRepositoryInterface
{
    public function all(): Collection
    {
        return Plant::with(['plantType', 'protectionProducts'])->get();
    }

    public function find(int $id): ?Plant
    {
        return Plant::with(['plantType', 'protectionProducts'])->find($id);
    }

    public function create(array $data): Plant
    {
        return DB::transaction(function () use ($data) {
            $plant = Plant::create($data);
            
            if (isset($data['protection_products']) && !empty($data['protection_products'])) {
                $plant->protectionProducts()->attach($data['protection_products']);
            }

            return $plant->load(['plantType', 'protectionProducts']);
        });
    }

    public function update(int $id, array $data): bool
    {
        return DB::transaction(function () use ($id, $data) {
            $plant = Plant::find($id);
            
            if (!$plant) {
                throw new ModelNotFoundException("Plant with ID {$id} not found.");
            }

            $plant->update($data);

            if (isset($data['protection_products'])) {
                $plant->protectionProducts()->sync($data['protection_products']);
            }

            return true;
        });
    }

    public function delete(int $id): bool
    {
        $plant = Plant::find($id);
        
        if (!$plant) {
            throw new ModelNotFoundException("Plant with ID {$id} not found.");
        }

        return $plant->delete();
    }

    public function attachProtectionProducts(int $plantId, array $productIds): void
    {
        $plant = Plant::find($plantId);
        
        if ($plant) {
            $plant->protectionProducts()->attach($productIds);
        }
    }

    public function detachProtectionProducts(int $plantId, array $productIds): void
    {
        $plant = Plant::find($plantId);
        
        if ($plant) {
            $plant->protectionProducts()->detach($productIds);
        }
    }

    public function syncProtectionProducts(int $plantId, array $productIds): void
    {
        $plant = Plant::find($plantId);
        
        if ($plant) {
            $plant->protectionProducts()->sync($productIds);
        }
    }
}
