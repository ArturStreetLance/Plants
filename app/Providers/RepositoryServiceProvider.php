<?php

namespace App\Providers;

use App\Repositories\PlantRepository;
use App\Repositories\PlantRepositoryInterface;
use App\Repositories\PlantProtectionProductRepository;
use App\Repositories\PlantProtectionProductRepositoryInterface;
use App\Repositories\PlantTypeRepository;
use App\Repositories\PlantTypeRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PlantTypeRepositoryInterface::class, PlantTypeRepository::class);
        $this->app->bind(PlantProtectionProductRepositoryInterface::class, PlantProtectionProductRepository::class);
        $this->app->bind(PlantRepositoryInterface::class, PlantRepository::class);
    }

    public function boot(): void
    {
    }
}
