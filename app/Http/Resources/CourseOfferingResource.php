<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseOfferingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'academic_year' => $this->academic_year,
            'term' => $this->term,
            'status' => $this->status,

            'course' => [
                'id' => $this->course?->id,
                'title' => $this->course?->title,
                'code' => $this->course?->code,
            ],

            'class_group' => [
                'id' => $this->classGroup?->id,
                'name' => $this->classGroup?->name,
                'code' => $this->classGroup?->code,
            ],

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}