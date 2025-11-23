<?php

namespace App\Repositories;

use App\Models\PlantProtectionProduct;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PlantProtectionProductRepository implements PlantProtectionProductRepositoryInterface
{
    public function all(): Collection
    {
        return PlantProtectionProduct::all();
    }

    public function find(int $id): ?PlantProtectionProduct
    {
        return PlantProtectionProduct::find($id);
    }

    public function create(array $data): PlantProtectionProduct
    {
        return PlantProtectionProduct::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $product = $this->find($id);
        
        if (!$product) {
            throw new ModelNotFoundException("PlantProtectionProduct with ID {$id} not found.");
        }

        return $product->update($data);
    }

    public function delete(int $id): bool
    {
        $product = $this->find($id);
        
        if (!$product) {
            throw new ModelNotFoundException("PlantProtectionProduct with ID {$id} not found.");
        }

        return $product->delete();
    }
}
