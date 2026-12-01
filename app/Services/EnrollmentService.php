<?php

namespace App\Services;

use App\Exceptions\ClassCapacityExceededException;
use App\Exceptions\DuplicateEnrollmentException;
use App\Exceptions\EnrollmentCannotBeCancelledException;
use App\Exceptions\InactiveCourseOfferingException;
use App\Models\CourseOffering;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class EnrollmentService
{
    public function create(array $data): Enrollment
    {
        return DB::transaction(function () use ($data) {

            $courseOffering = CourseOffering::with('classGroup')
                ->findOrFail($data['course_offering_id']);
            // Check whether the course offering is active
            if ($courseOffering->status !== 'active') {
                throw new InactiveCourseOfferingException();
            }
            // Check duplicate enrollment
            $exists = Enrollment::where('student_id', $data['student_id'])
                ->where('course_offering_id', $data['course_offering_id'])
                ->exists();
            if ($exists) {
                throw new DuplicateEnrollmentException();
            }
            // Count enrollments that still occupy a seat
            $enrollmentCount = $courseOffering->enrollments()
                ->whereIn('status', ['enrolled', 'completed'])
                ->count();
            if ($enrollmentCount >= $courseOffering->classGroup->capacity) {
                throw new ClassCapacityExceededException();
            }
            return Enrollment::create($data);
        });
    }
    public function getCourseOfferingEnrollmentSummary(int $courseOfferingId): array
    {
        CourseOffering::findOrFail($courseOfferingId);
        $counts = Enrollment::where('course_offering_id', $courseOfferingId)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'enrolled' => $counts['enrolled'] ?? 0,
            'dropped' => $counts['dropped'] ?? 0,
            'completed' => $counts['completed'] ?? 0,
        ];
    }

    public function getStudentEnrollmentSummary(int $studentId): array
    {
        Student::findOrFail($studentId);

        $counts = Enrollment::where('student_id', $studentId)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'enrolled' => $counts['enrolled'] ?? 0,
            'dropped' => $counts['dropped'] ?? 0,
            'completed' => $counts['completed'] ?? 0,
        ];
    }
    public function getAll(int $perPage = 10, array $filters = []): LengthAwarePaginator
    {
        $query = Enrollment::with([
            'student',
            'courseOffering.course',
            'courseOffering.classGroup',
        ]);
        if (isset($filters['course_offering_id'])) {
            $query->where('course_offering_id', $filters['course_offering_id']);
        }
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->paginate($perPage);
    }

    public function getById(int $id): Enrollment
    {
        return Enrollment::with([
            'student',
            'courseOffering.course',
            'courseOffering.classGroup',
        ])->findOrFail($id);
    }
    public function getCourseOfferingEnrollments(
        int $courseOfferingId,
        int $perPage = 10,
        ?string $status = null,
        ?string $search = null,
        ?int $classGroupId = null,
        string $sortOrder = 'desc'
    ) {
        CourseOffering::findOrFail($courseOfferingId);

        return Enrollment::with([
            'student',
            'courseOffering.classGroup',
        ])
            ->where('course_offering_id', $courseOfferingId)
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($search, function ($query) use ($search) {
                $query->whereHas('student', function ($studentQuery) use ($search) {
                    $studentQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($classGroupId, function ($query) use ($classGroupId) {
                $query->whereHas('courseOffering', function ($offeringQuery) use ($classGroupId) {
                    $offeringQuery->where('class_group_id', $classGroupId);
                });
            })
            ->orderBy('enrolled_at', $sortOrder)
            ->paginate($perPage);
    }
    public function update(int $id, array $data): Enrollment
    {
        return DB::transaction(function () use ($id, $data) {
            // 1. Find the existing enrollment
            $enrollment = Enrollment::findOrFail($id);
            // 2. Get the new student ID and course offering ID
            // If not provided, keep the existing values
            $studentId = $data['student_id'] ?? $enrollment->student_id;
            $courseOfferingId = $data['course_offering_id'] ?? $enrollment->course_offering_id;
            // 3. Check duplicate enrollment
            $duplicate = Enrollment::where('student_id', $studentId)
                ->where('course_offering_id', $courseOfferingId)
                ->where('id', '!=', $enrollment->id)
                ->exists();
            if ($duplicate) {
                throw new DuplicateEnrollmentException();
            }
            // 4. Determine what is changing
            $newStatus = $data['status'] ?? $enrollment->status;
            $movingOffering = $courseOfferingId != $enrollment->course_offering_id;
            $becomingActive = in_array($newStatus, ['enrolled', 'completed'])
                && !in_array($enrollment->status, ['enrolled', 'completed']);
            // 5. Check business rules when needed
            if ($movingOffering || $becomingActive) {
                $courseOffering = CourseOffering::with('classGroup')
                    ->findOrFail($courseOfferingId);
                // Check whether the course offering is active
                if ($courseOffering->status !== 'active') {
                    throw new InactiveCourseOfferingException();
                }
                // Count active enrollments in this offering
                $enrollmentCount = $courseOffering->enrollments()
                    ->whereIn('status', ['enrolled', 'completed'])
                    ->when(
                        !$movingOffering,
                        fn($query) => $query->where('id', '!=', $enrollment->id)
                    )
                    ->count();
                // Check class capacity
                if ($enrollmentCount >= $courseOffering->classGroup->capacity) {
                    throw new ClassCapacityExceededException();
                }
            }
            // 6. Update enrollment
            $enrollment->update($data);
            // 7. Return updated enrollment with relationships
            return $enrollment->load([
                'student',
                'courseOffering.course',
                'courseOffering.classGroup',
            ]);
        });
    }
    public function cancel(int $id): Enrollment
    {
        return DB::transaction(function () use ($id) {
            // 1. Find enrollment
            $enrollment = Enrollment::findOrFail($id);
            // 2. Check whether enrollment can be cancelled
            if ($enrollment->status !== 'enrolled') {
                throw new EnrollmentCannotBeCancelledException();
            }
            // 3. Change status to dropped
            $enrollment->update([
                'status' => 'dropped',
            ]);
            // 4. Return updated enrollment
            return $enrollment->load([
                'student',
                'courseOffering.course',
                'courseOffering.classGroup',
            ]);
        });
    }
    public function getStudentEnrollments(
        int $studentId,
        int $perPage = 10,
        ?string $status = null,
        ?int $courseOfferingId = null,
        string $sortOrder = 'desc'
    ) {
        return Enrollment::with([
            'courseOffering.course',
            'courseOffering.classGroup',
        ])
            ->where('student_id', $studentId)
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($courseOfferingId, function ($query) use ($courseOfferingId) {
                $query->where('course_offering_id', $courseOfferingId);
            })
            ->orderBy('enrolled_at', $sortOrder)
            ->paginate($perPage);
    }
    //for get one details studentenrollment
    public function getStudentEnrollment(
        int $studentId,
        int $enrollmentId
    ): Enrollment {
        return Enrollment::with([
            'student',
            'courseOffering.course',
            'courseOffering.classGroup',
        ])
            ->where('student_id', $studentId)
            ->where('id', $enrollmentId)
            ->firstOrFail();
    }
    public function delete(int $id): void
    {
        $enrollment = Enrollment::findOrFail($id);

        $enrollment->delete();
    }
}
