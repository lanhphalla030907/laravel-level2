<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
     protected $fillable = [
        'title',
        'code',
        'description',
        'credits',
        'status',
    ];
    public function offerings()
    {
        return $this->hasMany(CourseOffering::class);
    }
}
