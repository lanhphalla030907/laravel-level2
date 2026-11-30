<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\StoreClassGroupRequest;
use App\Http\Requests\UpdateClassGroupRequest;
use App\Http\Resources\ClassGroupResource;
use App\Services\ClassGroupService;
use Illuminate\Http\Request;

class ClassGroupController extends Controller
{
    public function __construct(
        private ClassGroupService $classGroupService
    ) {}

    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 10);

        $classGroups = $this->classGroupService->getAll($perPage);

        return response()->json([
            'success' => true,
            'data' => ClassGroupResource::collection($classGroups->items())->resolve(),
            'pagination' => [
                'current_page' => $classGroups->currentPage(),
                'last_page' => $classGroups->lastPage(),
                'per_page' => $classGroups->perPage(),
                'total' => $classGroups->total(),
            ],
        ]);
    }

    public function store(StoreClassGroupRequest $request)
    {
        $classGroup = $this->classGroupService->create($request->validated());

        return ApiResponse::success(
            new ClassGroupResource($classGroup),
            'Class group created successfully'
        );
    }

    public function show(int $id)
    {
        $classGroup = $this->classGroupService->getById($id);

        return ApiResponse::success(
            new ClassGroupResource($classGroup)
        );
    }

    public function update(UpdateClassGroupRequest $request, int $id)
    {
        $classGroup = $this->classGroupService->update(
            $id,
            $request->validated()
        );

        return ApiResponse::success(
            new ClassGroupResource($classGroup),
            'Class group updated successfully'
        );
    }

    public function destroy(int $id)
    {
        $this->classGroupService->delete($id);

        return ApiResponse::success(
            null,
            'Class group deleted successfully'
        );
    }
}