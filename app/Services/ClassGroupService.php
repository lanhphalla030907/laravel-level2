<?php

namespace App\Services;

use App\Models\ClassGroup;

class ClassGroupService
{
    public function create(array $data): ClassGroup
    {
        return ClassGroup::create($data);
    }

    public function getAll(int $perPage = 10)
    {
        return ClassGroup::paginate($perPage);
    }

    public function getById(string $id): ClassGroup
    {
        return ClassGroup::findOrFail($id);
    }

    public function update(string $id, array $data): ClassGroup
    {
        $classGroup = $this->getById($id);
        $classGroup->update($data);

        return $classGroup;
    }

    public function delete(string $id): void
    {
        $classGroup = $this->getById($id);
        $classGroup->delete();
    }
}