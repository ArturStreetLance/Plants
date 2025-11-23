<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePlantTypeRequest;
use App\Http\Requests\UpdatePlantTypeRequest;
use App\Http\Resources\PlantTypeResource;
use App\Repositories\PlantTypeRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class PlantTypeController extends Controller
{
    public function __construct(
        private PlantTypeRepositoryInterface $repository
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $plantTypes = $this->repository->all();
        
        return PlantTypeResource::collection($plantTypes);
    }

    public function store(StorePlantTypeRequest $request): PlantTypeResource
    {
        try {
            $plantType = $this->repository->create($request->validated());
            
            return new PlantTypeResource($plantType);
        } catch (\Exception $e) {
            Log::error('Failed to create plant type', ['error' => $e->getMessage()]);
            abort(Response::HTTP_INTERNAL_SERVER_ERROR, 'Failed to create plant type');
        }
    }

    public function show(int $id): PlantTypeResource
    {
        try {
            $plantType = $this->repository->find($id);
            
            if (!$plantType) {
                abort(Response::HTTP_NOT_FOUND, 'Plant type not found');
            }
            
            return new PlantTypeResource($plantType);
        } catch (ModelNotFoundException $e) {
            abort(Response::HTTP_NOT_FOUND, 'Plant type not found');
        }
    }

    public function update(UpdatePlantTypeRequest $request, int $id): PlantTypeResource
    {
        try {
            $this->repository->update($id, $request->validated());
            
            $plantType = $this->repository->find($id);
            
            return new PlantTypeResource($plantType);
        } catch (ModelNotFoundException $e) {
            abort(Response::HTTP_NOT_FOUND, 'Plant type not found');
        } catch (\Exception $e) {
            Log::error('Failed to update plant type', ['id' => $id, 'error' => $e->getMessage()]);
            abort(Response::HTTP_INTERNAL_SERVER_ERROR, 'Failed to update plant type');
        }
    }

    public function destroy(int $id): Response
    {
        try {
            $this->repository->delete($id);
            
            return response()->noContent();
        } catch (ModelNotFoundException $e) {
            abort(Response::HTTP_NOT_FOUND, 'Plant type not found');
        } catch (\Exception $e) {
            Log::error('Failed to delete plant type', ['id' => $id, 'error' => $e->getMessage()]);
            abort(Response::HTTP_INTERNAL_SERVER_ERROR, 'Failed to delete plant type');
        }
    }
}
