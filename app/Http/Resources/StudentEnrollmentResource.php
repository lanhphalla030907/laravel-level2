<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentEnrollmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'course' => [
                'title' => $this->courseOffering->course->title,
                'code' => $this->courseOffering->course->code,
            ],
            'class_group' => [
                'name' => $this->courseOffering->classGroup->name,
                'code' => $this->courseOffering->classGroup->code,
            ],
            'academic_year' => $this->courseOffering->academic_year,
            'term' => $this->courseOffering->term,
            'status' => $this->status,
            'enrolled_at' => $this->enrolled_at,
        ];
    }
}