<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\StudentIndexRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Http\Resources\StudentResource;
use App\Services\StudentService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;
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


    #[OA\Get(
        path: '/api/students',
        operationId: 'getStudents',
        tags: ['Students'],
        summary: 'Get all students',
        responses: [
            new OA\Response(
                response: 200,
                description: 'Students retrieved successfully'
            )
        ]
    )]
    public function index(StudentIndexRequest $req): JsonResponse
    {
        $filters = $req->validated();
        $perPage = (int) ($filters['per_page'] ?? 10);
        $search = $filters['search'] ?? null;
        $status = $filters['status'] ?? null;
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $paginator = $this->studentService->getAll($perPage, $search, $status, $sortBy, $sortOrder);
        $studentsCount = $this->studentService->getStudentsCount();
        $student = StudentResource::collection($paginator)->resolve(); //resolve is convert the resource to the array
        return ApiResponse::success(
            [
                'students_count'=> $studentsCount,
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
    #[OA\Post(
        path: '/api/students',
        operationId: 'createStudent',
        tags: ['Students'],
        security: [['bearerAuth' => []]],
        summary: 'Create a new student',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    required: ['name', 'email'],
                    properties: [
                        new OA\Property(
                            property: 'name',
                            type: 'string',
                            example: 'John Doe'
                        ),
                        new OA\Property(
                            property: 'email',
                            type: 'string',
                            format: 'email',
                            example: 'john@example.com'
                        ),
                        new OA\Property(
                            property: 'age',
                            type: 'integer',
                            nullable: true,
                            example: 20
                        ),
                        new OA\Property(
                            property: 'photo',
                            type: 'string',
                            format: 'binary'
                        )
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Student created successfully'
            ),
            new OA\Response(
                response: 422,
                description: 'Validation failed'
            )
        ]
    )]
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
    #[OA\Get(
        path: '/api/students/{id}',
        operationId: 'getStudentById',
        tags: ['Students'],
        summary: 'Get one student by ID',
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'string'),
                example: '1'
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Student retrieved successfully'
            ),
            new OA\Response(
                response: 404,
                description: 'Student not found'
            )
        ]
    )]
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
    #[OA\Put(
        path: '/api/students/{id}',
        operationId: 'updateStudent',
        tags: ['Students'],
        summary: 'Update a student',
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'string'),
                example: '1'
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    properties: [
                        new OA\Property(
                            property: 'name',
                            type: 'string',
                            example: 'Updated Student Name'
                        ),
                        new OA\Property(
                            property: 'email',
                            type: 'string',
                            format: 'email',
                            example: 'updated@example.com'
                        ),
                        new OA\Property(
                            property: 'age',
                            type: 'integer',
                            nullable: true,
                            example: 21
                        ),
                        new OA\Property(
                            property: 'photo',
                            type: 'string',
                            format: 'binary'
                        )
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Student updated successfully'
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated'
            ),
            new OA\Response(
                response: 403,
                description: 'Forbidden'
            ),
            new OA\Response(
                response: 404,
                description: 'Student not found'
            ),
            new OA\Response(
                response: 422,
                description: 'Validation failed'
            )
        ]
    )]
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
    #[OA\Delete(
        path: '/api/students/{id}',
        operationId: 'deleteStudent',
        tags: ['Students'],
        summary: 'Delete a student',
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'string'),
                example: '1'
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Student deleted successfully'
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Student not found')
        ]
    )]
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
