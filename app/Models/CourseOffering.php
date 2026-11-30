<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseOffering extends Model
{
    protected $fillable = [
        'course_id',
        'class_group_id',
        'academic_year',
        'term',
        'status',
    ];
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    public function classGroup()
    {
        return $this->belongsTo(ClassGroup::class);
    }
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }
}
