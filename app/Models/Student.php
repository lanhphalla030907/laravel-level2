<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
    'name',
    'email',
    'age',
    'photo_path',
    'user_id',
    'status'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
