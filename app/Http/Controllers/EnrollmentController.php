<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\EnrollmentIndexRequest;
use App\Http\Requests\StoreEnrollmentRequest;
use App\Http\Requests\UpdateEnrollmentRequest;
use App\Http\Resources\CourseOfferingEnrollmentResource;
use App\Http\Resources\EnrollmentResource;
use App\Http\Resources\StudentEnrollmentResource;
use App\Services\EnrollmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function __construct(
        private EnrollmentService $enrollmentService
    ) {}

    public function index(EnrollmentIndexRequest $request)
    {
        $perPage = (int) $request->query('per_page', 10);

        $filters = $request->validated();

        $enrollments = $this->enrollmentService->getAll($perPage, $filters);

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
    public function courseOfferingEnrollments(
        Request $request,
        int $courseOfferingId
    ) {
        $validated = $request->validate([
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'status' => ['sometimes', 'in:enrolled,dropped,completed'],
            'search' => ['sometimes', 'string', 'max:255'],
            'class_group_id' => ['sometimes', 'integer', 'exists:class_groups,id'],
            'sort_order' => ['sometimes', 'in:asc,desc'],
        ]);

        $perPage = $validated['per_page'] ?? 10;
        $status = $validated['status'] ?? null;
        $search = $validated['search'] ?? null;
        $classGroupId = $validated['class_group_id'] ?? null;
        $sortOrder = $validated['sort_order'] ?? 'desc';
        $enrollments = $this->enrollmentService
            ->getCourseOfferingEnrollments(
                $courseOfferingId,
                $perPage,
                $status,
                $search,
                $classGroupId,
                $sortOrder
            );

        return response()->json([
            'success' => true,
            'message' => 'Course offering enrollments retrieved successfully.',
            'data' => CourseOfferingEnrollmentResource::collection($enrollments)->resolve(),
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
    public function courseOfferingEnrollmentSummary(int $courseOfferingId)
    {
        $summary = $this->enrollmentService
            ->getCourseOfferingEnrollmentSummary($courseOfferingId);

        return ApiResponse::success(
            $summary,
            'Course offering enrollment summary retrieved successfully.'
        );
    }
    public function studentEnrollmentSummary(int $studentId)
    {
        $summary = $this->enrollmentService
            ->getStudentEnrollmentSummary($studentId);

        return ApiResponse::success(
            $summary,
            'Student enrollment summary retrieved successfully.'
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
    public function studentEnrollments(
        Request $request,
        int $studentId
    ): JsonResponse {
        $validated = $request->validate([
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'status' => ['sometimes', 'in:enrolled,dropped,completed'],
            'course_offering_id' => ['sometimes', 'integer', 'exists:course_offerings,id'],
            'sort_order' => ['sometimes', 'in:asc,desc'],
            
        ]);

        $perPage = $validated['per_page'] ?? 10;
        $status = $validated['status'] ?? null;
        $courseOfferingId = $validated['course_offering_id'] ?? null;
        $sortOrder = $validated['sort_order'] ?? 'desc';
        $enrollments = $this->enrollmentService
            ->getStudentEnrollments($studentId, $perPage, $status, $courseOfferingId, $sortOrder);

        return response()->json([
            'success' => true,
            'message' => 'Student enrollment history retrieved successfully.',
            'data' => StudentEnrollmentResource::collection($enrollments)->resolve(),
            'pagination' => [
                'current_page' => $enrollments->currentPage(),
                'last_page' => $enrollments->lastPage(),
                'per_page' => $enrollments->perPage(),
                'total' => $enrollments->total(),
            ],
        ]);
    }
    public function studentEnrollment(
        int $studentId,
        int $enrollmentId
    ): JsonResponse {
        $enrollment = $this->enrollmentService
            ->getStudentEnrollment($studentId, $enrollmentId);

        return ApiResponse::success(
            new StudentEnrollmentResource($enrollment),
            'Student enrollment details retrieved successfully.'
        );
    }
    public function cancel(int $id)
    {
        $enrollment = $this->enrollmentService->cancel($id);
        return ApiResponse::success(
            new EnrollmentResource($enrollment),
            'Enrollment cancelled successfully.'
        );
    }
}
