<?php

namespace App\Services;

use App\Exceptions\CourseNotFoundException;
use App\Models\Course;
use Illuminate\Support\Facades\Cache;

class CourseService
{
    public function getCouresCount(): int{
        return Cache::remember('course_count',60,function(){
            return Course::count();
        });
    }
    public function create(array $data): Course
    {
        Cache::forget('course_count');
        return Course::create($data);
    }

    public function getAll(
        int $perPage = 10,
        ?string $search = null,
        ?string $status = null,
    ){
        $query = Course::query();

        if ($search !== null && $search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('code', 'like', '%' . $search . '%');
            });
        }

        if ($status !== null && $status !== '') {
            $query->where('status', $status);
        }

        return $query->paginate($perPage);
    }
    public function getById(string $id): Course
    {
        $course = Course::find($id);
        if(!$course){
            throw new CourseNotFoundException(
                'Course Not Found',404
            );
        }
        return $course;
    }
    public function update(string $id,array $data): Course
    {
        $course = $this->getById($id);
        $course->update($data);
        return $course;
    }
    public function delete(string $id):void
    {
      $course = $this->getById($id);
      $course->delete();
    Cache::forget('course_count');
    }
}