<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseOfferingEnrollmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'student' => [
                'id' => $this->student->id,
                'name' => $this->student->name,
                'email' => $this->student->email,
            ],

            'class_group' => [
                'id' => $this->courseOffering->classGroup->id,
                'name' => $this->courseOffering->classGroup->name,
                'code' => $this->courseOffering->classGroup->code,
            ],

            'status' => $this->status,
            'enrolled_at' => $this->enrolled_at,
        ];
    }
}
