<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $courseId = $this->route('id');

        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'code' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('courses', 'code')->ignore($courseId),
            ],
            'description' => ['sometimes', 'nullable', 'string'],
            'credits' => ['sometimes', 'integer', 'min:1'],
            'status' => ['sometimes', 'in:active,inactive'],
        ];
    }
    public function messages(): array
    {
        return [
            'title.required' => 'Course title is required.',
            'title.string' => 'Course title must be text.',
            'title.max' => 'Course title may not be greater than 255 characters.',

            'code.required' => 'Course code is required.',
            'code.string' => 'Course code must be text.',
            'code.max' => 'Course code may not be greater than 50 characters.',
            'code.unique' => 'This course code has already been taken.',

            'description.string' => 'Course description must be text.',

            'credits.integer' => 'Credits must be a whole number.',
            'credits.min' => 'Credits must be at least 1.',

            'status.in' => 'Status must be either active or inactive.',
        ];
    }
}
