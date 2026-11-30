<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Http\Resources\CourseResource;
use App\Services\CourseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function __construct(
        private CourseService $courseService
    ) {}

    public function store(StoreCourseRequest $req): JsonResponse
    {
        $data = $req->validated();
        $course = $this->courseService->create($data);

        return ApiResponse::success(
            (new CourseResource($course))->resolve(),
            'Course created successfully',
            201
        );
    }
    public function index(Request $req): JsonResponse
    {
        $perPage = (int) ($req->query('per_page') ?? 10);
        $search = $req->query('search');
        $status = $req->query('status');
        $paginator = $this->courseService->getAll($perPage,$search, $status);
        $courseCount = $this->courseService->getCouresCount();
        $course = CourseResource::collection($paginator)->resolve();
        return ApiResponse::success(
            [
                'course_count' => $courseCount,
                'course' => $course,
                 'pagination' => [
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                ],
            ],
            'Course retrieved successfully'
        );
    }

    public function show(string $id): JsonResponse
    {
        $course = $this->courseService->getById($id);

        return ApiResponse::success(
            (new CourseResource($course))->resolve(),
            'Course retrieved successfully'
        );
    }

    public function update(
        UpdateCourseRequest $req,
        string $id
    ): JsonResponse {
        $data = $req->validated();
        $course = $this->courseService->update($id, $data);

        return ApiResponse::success(
            (new CourseResource($course))->resolve(),
            'Course updated successfully'
        );
    }

    public function destroy(string $id): JsonResponse
    {
        $this->courseService->delete($id);

        return ApiResponse::success(
            null,
            'Course deleted successfully'
        );
    }
}
