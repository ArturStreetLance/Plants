<?php

namespace App\Repositories;

use App\Models\PlantProtectionProduct;
use Illuminate\Database\Eloquent\Collection;

interface PlantProtectionProductRepositoryInterface
{
    public function all(): Collection;

    public function find(int $id): ?PlantProtectionProduct;

    public function create(array $data): PlantProtectionProduct;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
