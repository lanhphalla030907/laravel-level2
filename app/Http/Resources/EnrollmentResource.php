<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EnrollmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'student' => [
                'id' => $this->student?->id,
                'name' => $this->student?->name,
                'email' => $this->student?->email,
            ],

            'course_offering' => [
                'id' => $this->courseOffering?->id,
                'academic_year' => $this->courseOffering?->academic_year,
                'term' => $this->courseOffering?->term,

                'course' => [
                    'id' => $this->courseOffering?->course?->id,
                    'title' => $this->courseOffering?->course?->title,
                    'code' => $this->courseOffering?->course?->code,
                ],

                'class_group' => [
                    'id' => $this->courseOffering?->classGroup?->id,
                    'name' => $this->courseOffering?->classGroup?->name,
                    'code' => $this->courseOffering?->classGroup?->code,
                ],
            ],

            'enrolled_at' => $this->enrolled_at,
            'status' => $this->status,

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}