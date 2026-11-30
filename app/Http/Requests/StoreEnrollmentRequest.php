<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEnrollmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_id' => [
                'required',
                'integer',
                'exists:students,id',
            ],

            'course_offering_id' => [
                'required',
                'integer',
                'exists:course_offerings,id',
            ],

            'status' => [
                'sometimes',
                'in:enrolled,dropped,completed',
            ],
            'enrolled_at' => [
                'sometimes',
                'date',
            ],
        ];
    }
}
