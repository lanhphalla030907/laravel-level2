<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassGroup extends Model
{
    protected $fillable = [
        'name',
        'code',
        'capacity',
        'status',
    ];
     public function offerings()
    {
        return $this->hasMany(CourseOffering::class);
    }
}
