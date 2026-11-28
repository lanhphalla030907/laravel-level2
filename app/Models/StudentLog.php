<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentLog extends Model
{
  protected $fillable = [ 
    'student_id',
    'action'
  ];
}
