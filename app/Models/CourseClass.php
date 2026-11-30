<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseClass extends Model
{
    protected $fillable = [
        'course_id',
        'name',
        'code',
        'capacity',
        'status',
        'days_of_week',
        'start_time',
        'end_time',
    ];

    protected function casts(): array
    {
        return [
            'days_of_week' => 'array',
        ];
    }
}