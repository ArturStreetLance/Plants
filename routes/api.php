<?php

use App\Http\Controllers\Api\PlantController;
use App\Http\Controllers\Api\PlantProtectionProductController;
use App\Http\Controllers\Api\PlantTypeController;
use Illuminate\Support\Facades\Route;

Route::apiResource('plant-types', PlantTypeController::class);
Route::apiResource('plant-protection-products', PlantProtectionProductController::class);
Route::apiResource('plants', PlantController::class);

