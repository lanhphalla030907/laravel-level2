<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\StoreEnrollmentRequest;
use App\Http\Requests\UpdateEnrollmentRequest;
use App\Http\Resources\EnrollmentResource;
use App\Services\EnrollmentService;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function __construct(
        private EnrollmentService $enrollmentService
    ) {}

    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 10);

        $enrollments = $this->enrollmentService->getAll($perPage);

        return response()->json([
            'success' => true,
            'data' => EnrollmentResource::collection($enrollments->items())->resolve(),
            'pagination' => [
                'current_page' => $enrollments->currentPage(),
                'last_page' => $enrollments->lastPage(),
                'per_page' => $enrollments->perPage(),
                'total' => $enrollments->total(),
            ],
        ]);
    }

    public function store(StoreEnrollmentRequest $request)
    {
        $enrollment = $this->enrollmentService->create(
            $request->validated()
        );

        $enrollment->load([
            'student',
            'courseOffering.course',
            'courseOffering.classGroup',
        ]);

        return ApiResponse::success(
            new EnrollmentResource($enrollment),
            'Enrollment created successfully'
        );
    }

    public function show(int $id)
    {
        $enrollment = $this->enrollmentService->getById($id);

        return ApiResponse::success(
            new EnrollmentResource($enrollment),
            'Enrollment retrieved successfully'
        );
    }

    public function update(UpdateEnrollmentRequest $request, int $id)
    {
        $enrollment = $this->enrollmentService->update(
            $id,
            $request->validated()
        );

        return ApiResponse::success(
            new EnrollmentResource($enrollment),
            'Enrollment updated successfully'
        );
    }

    public function destroy(int $id)
    {
        $this->enrollmentService->delete($id);

        return ApiResponse::success(
            null,
            'Enrollment deleted successfully'
        );
    }
}