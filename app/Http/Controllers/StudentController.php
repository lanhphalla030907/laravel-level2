<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\StudentIndexRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Http\Resources\StudentResource;
use App\Services\StudentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function __construct(
        private StudentService $studentService
    ) {}

    /**
     * Display all students.
     */
    // public function index(): JsonResponse
    // {
    //     $students = StudentResource::collection(
    //         $this->studentService->getAll()
    //     )->resolve();

    //     return ApiResponse::success(
    //         $students,
    //         'Students retrieved successfully'
    //     );
    // } //no pagination
    public function index(StudentIndexRequest $req): JsonResponse
    {
        $filters = $req->validated();
        $perPage = (int) ($filters['per_page'] ?? 10);
        $search = $filters['search'] ?? null;
        $status = $filters['status'] ?? null;
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $paginator = $this->studentService->getAll($perPage, $search, $status, $sortBy, $sortOrder);
        $student = StudentResource::collection($paginator)->resolve(); //resolve is convert the resource to the array
        return ApiResponse::success(
            [
                'students' => $student,
                'pagination' => [
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                ],
            ],
            'Students retrieved successfully'
        );
    }

    /**
     * Store a new student.
     */
    public function store(StoreStudentRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')
                ->store('students/photos', 'public');
        }

        unset($data['photo']);

        $student = $this->studentService->create($data);

        return ApiResponse::success(
            (new StudentResource($student))->resolve(),
            'Student created successfully',
            201
        );
    }

    /**
     * Display one student.
     */
    public function show(string $id): JsonResponse
    {
        $student = $this->studentService->getById($id);

        return ApiResponse::success(
            (new StudentResource($student))->resolve(),
            'Student retrieved successfully'
        );
    }

    /**
     * Update a student.
     */
    public function update(
        UpdateStudentRequest $request,
        string $id
    ): JsonResponse {
        $data = $request->validated();

        $existingStudent = $this->studentService->getById($id);

        $this->authorize('update', $existingStudent);

        $oldPhotoPath = $existingStudent->photo_path;

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')
                ->store('students/photos', 'public');
        }

        unset($data['photo']);

        $student = $this->studentService->update($id, $data);

        if ($request->hasFile('photo') && $oldPhotoPath) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return ApiResponse::success(
            (new StudentResource($student))->resolve(),
            'Student updated successfully'
        );
    }

    /**
     * Delete a student.
     */
    public function destroy(string $id): JsonResponse
    {
        $student = $this->studentService->getById($id);

        $this->authorize('delete', $student);

        $photoPath = $student->photo_path;

        $this->studentService->delete($id);

        if ($photoPath) {
            Storage::disk('public')->delete($photoPath);
        }

        return ApiResponse::success(
            null,
            'Student deleted successfully'
        );
    }
}
