<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\StoreCourseOfferingRequest;
use App\Http\Requests\UpdateCourseOfferingRequest;
use App\Http\Resources\CourseOfferingResource;
use App\Services\CourseOfferingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseOfferingController extends Controller
{
    public function __construct(
        private CourseOfferingService $courseOfferingService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->query('per_page', 10);
        $perPage = max(1, min($perPage, 100));

        $offerings = $this->courseOfferingService->getAll($perPage);

        return response()->json([
            'success' => true,
            'data' => CourseOfferingResource::collection($offerings)->resolve(),
            'pagination' => [
                'current_page' => $offerings->currentPage(),
                'last_page' => $offerings->lastPage(),
                'per_page' => $offerings->perPage(),
                'total' => $offerings->total(),
            ],
        ]);
    }

    public function store(StoreCourseOfferingRequest $request): JsonResponse
    {
        $courseOffering = $this->courseOfferingService->create(
            $request->validated()
        );

        return ApiResponse::success(
            (new CourseOfferingResource($courseOffering))->resolve(),
            'Course Offering created successfully',
            201
        );
    }

    public function show(string $id): JsonResponse
    {
        $courseOffering = $this->courseOfferingService->getById($id);

        return ApiResponse::success(
            (new CourseOfferingResource($courseOffering))->resolve(),
            'Course Offering retrieved successfully'
        );
    }

    public function update(
        UpdateCourseOfferingRequest $request,
        string $id
    ): JsonResponse {
        $courseOffering = $this->courseOfferingService->update(
            $id,
            $request->validated()
        );

        return ApiResponse::success(
            (new CourseOfferingResource($courseOffering))->resolve(),
            'Course Offering updated successfully'
        );
    }
    public function destroy(string $id): JsonResponse
    {
        $this->courseOfferingService->delete($id);

        return ApiResponse::success(
            null,
            'Course Offering deleted successfully'
        );
    }
}
