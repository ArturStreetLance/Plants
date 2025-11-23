<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePlantRequest;
use App\Http\Requests\UpdatePlantRequest;
use App\Http\Resources\PlantResource;
use App\Repositories\PlantRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class PlantController extends Controller
{
    public function __construct(
        private PlantRepositoryInterface $repository
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $plants = $this->repository->all();
        
        return PlantResource::collection($plants);
    }

    public function store(StorePlantRequest $request): PlantResource
    {
        try {
            $plant = $this->repository->create($request->validated());
            
            return new PlantResource($plant);
        } catch (\Exception $e) {
            Log::error('Failed to create plant', ['error' => $e->getMessage()]);
            abort(Response::HTTP_INTERNAL_SERVER_ERROR, 'Failed to create plant');
        }
    }

    public function show(int $id): PlantResource
    {
        try {
            $plant = $this->repository->find($id);
            
            if (!$plant) {
                abort(Response::HTTP_NOT_FOUND, 'Plant not found');
            }
            
            return new PlantResource($plant);
        } catch (ModelNotFoundException $e) {
            abort(Response::HTTP_NOT_FOUND, 'Plant not found');
        }
    }

    public function update(UpdatePlantRequest $request, int $id): PlantResource
    {
        try {
            $this->repository->update($id, $request->validated());
            
            $plant = $this->repository->find($id);
            
            return new PlantResource($plant);
        } catch (ModelNotFoundException $e) {
            abort(Response::HTTP_NOT_FOUND, 'Plant not found');
        } catch (\Exception $e) {
            Log::error('Failed to update plant', ['id' => $id, 'error' => $e->getMessage()]);
            abort(Response::HTTP_INTERNAL_SERVER_ERROR, 'Failed to update plant');
        }
    }

    public function destroy(int $id): Response
    {
        try {
            $this->repository->delete($id);
            
            return response()->noContent();
        } catch (ModelNotFoundException $e) {
            abort(Response::HTTP_NOT_FOUND, 'Plant not found');
        } catch (\Exception $e) {
            Log::error('Failed to delete plant', ['id' => $id, 'error' => $e->getMessage()]);
            abort(Response::HTTP_INTERNAL_SERVER_ERROR, 'Failed to delete plant');
        }
    }
}
