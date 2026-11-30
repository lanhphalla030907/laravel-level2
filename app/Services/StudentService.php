<?php

namespace App\Services;

use App\Exceptions\StudentNotFoundException;
use App\Jobs\SendStudentNotification;
use App\Models\Student;
use App\Models\StudentLog;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class StudentService
{


    public function getStudentsCount(): int
    {
        return Cache::remember('student_count', 60, function () {
            return Student::count();
        });
    }
    public function create(array $data): Student
    {
        $student = DB::transaction(function () use ($data) {
            $student = Student::create($data);
            StudentLog::create([
                'student_id' => $student->id,
                'action' => 'created',
            ]);
            return $student;
        });
        Cache::forget('students_count');
        SendStudentNotification::dispatch($student->id)->afterCommit();
        return $student;
    }
    public function getAll(
        int $perPage = 10,
        ?string $search = null,
        ?string $status = null,
        string $sortBy = 'created_at',
        string $sortOrder = 'desc'
    ) {
        $query = Student::with('user'); //Eager Loading
        if ($search !== null && $search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }
        if ($status !== null && $status !== '') {
            $query->where('status', $status);
        }
        // return Student::all(); for get the all data
        $query->orderBy($sortBy, $sortOrder);
        return $query->paginate($perPage);
    }
    public function getById(string $id): Student
    {
        $student = Student::find($id);
        if (!$student) {
            throw new StudentNotFoundException(
                'Student not found',
                404
            );
        }
        return $student;
    }
    public function update(string $id, array $data): Student
    {
        $student = $this->getById($id);
        $student->update($data); //return true or false
        return $student;
    }
    public function delete(string $id): void
    {
        $student = $this->getById($id);

        $student->delete();
        Cache::forget('studetns_count');
    }
}
