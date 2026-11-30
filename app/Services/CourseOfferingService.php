<?php

namespace App\Services;

use App\Exceptions\CourseNotFoundException;
use App\Models\CourseOffering;

class CourseOfferingService
{
    public function getAll(int $perPage = 10)
    {
        return CourseOffering::with(['course', 'classGroup'])
            ->paginate($perPage);
    }
    public function create(array $data): CourseOffering
    {
        return CourseOffering::create($data);
    }
    public function getById(string $id): CourseOffering
    {
        $courseOfferering = CourseOffering::find($id);
        if (!$courseOfferering) {
            throw new CourseNotFoundException(
                'CourseOffering Not Found',
                404
            );
        }
        return $courseOfferering;
    }
    public function update(string $id, array $data): CourseOffering
    {
        $courseOfferering = $this->getById($id);
        $courseOfferering->update($data);
        return $courseOfferering;
    }
    public function delete(string $id): void
    {
        $courseOfferering = $this->getById($id);
        $courseOfferering->delete();
    }
}
