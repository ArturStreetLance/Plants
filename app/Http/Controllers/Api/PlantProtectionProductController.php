<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePlantProtectionProductRequest;
use App\Http\Requests\UpdatePlantProtectionProductRequest;
use App\Http\Resources\PlantProtectionProductResource;
use App\Repositories\PlantProtectionProductRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class PlantProtectionProductController extends Controller
{
    public function __construct(
        private PlantProtectionProductRepositoryInterface $repository
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $products = $this->repository->all();
        
        return PlantProtectionProductResource::collection($products);
    }

    public function store(StorePlantProtectionProductRequest $request): PlantProtectionProductResource
    {
        try {
            $product = $this->repository->create($request->validated());
            
            return new PlantProtectionProductResource($product);
        } catch (\Exception $e) {
            Log::error('Failed to create protection product', ['error' => $e->getMessage()]);
            abort(Response::HTTP_INTERNAL_SERVER_ERROR, 'Failed to create protection product');
        }
    }

    public function show(int $id): PlantProtectionProductResource
    {
        try {
            $product = $this->repository->find($id);
            
            if (!$product) {
                abort(Response::HTTP_NOT_FOUND, 'Protection product not found');
            }
            
            return new PlantProtectionProductResource($product);
        } catch (ModelNotFoundException $e) {
            abort(Response::HTTP_NOT_FOUND, 'Protection product not found');
        }
    }

    public function update(UpdatePlantProtectionProductRequest $request, int $id): PlantProtectionProductResource
    {
        try {
            $this->repository->update($id, $request->validated());
            
            $product = $this->repository->find($id);
            
            return new PlantProtectionProductResource($product);
        } catch (ModelNotFoundException $e) {
            abort(Response::HTTP_NOT_FOUND, 'Protection product not found');
        } catch (\Exception $e) {
            Log::error('Failed to update protection product', ['id' => $id, 'error' => $e->getMessage()]);
            abort(Response::HTTP_INTERNAL_SERVER_ERROR, 'Failed to update protection product');
        }
    }

    public function destroy(int $id): Response
    {
        try {
            $this->repository->delete($id);
            
            return response()->noContent();
        } catch (ModelNotFoundException $e) {
            abort(Response::HTTP_NOT_FOUND, 'Protection product not found');
        } catch (\Exception $e) {
            Log::error('Failed to delete protection product', ['id' => $id, 'error' => $e->getMessage()]);
            abort(Response::HTTP_INTERNAL_SERVER_ERROR, 'Failed to delete protection product');
        }
    }
}
