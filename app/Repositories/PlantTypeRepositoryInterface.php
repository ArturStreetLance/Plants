<?php

namespace App\Repositories;

use App\Models\PlantType;
use Illuminate\Database\Eloquent\Collection;

interface PlantTypeRepositoryInterface
{
    public function all(): Collection;

    public function find(int $id): ?PlantType;

    public function create(array $data): PlantType;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;
}
