<?php

namespace App\Services;

use App\Models\Enrollment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class EnrollmentService
{
    public function create(array $data): Enrollment
    {
        return DB::transaction(function () use ($data) {
            return Enrollment::create($data);
        });
    }

    public function getAll(int $perPage = 10): LengthAwarePaginator
    {
        return Enrollment::with([
            'student',
            'courseOffering.course',
            'courseOffering.classGroup',
        ])->paginate($perPage);
    }

    public function getById(int $id): Enrollment
    {
        return Enrollment::with([
            'student',
            'courseOffering.course',
            'courseOffering.classGroup',
        ])->findOrFail($id);
    }

    public function update(int $id, array $data): Enrollment
    {
        $enrollment = Enrollment::findOrFail($id);

        $enrollment->update($data);

        return $enrollment->load([
            'student',
            'courseOffering.course',
            'courseOffering.classGroup',
        ]);
    }

    public function delete(int $id): void
    {
        $enrollment = Enrollment::findOrFail($id);

        $enrollment->delete();
    }
}