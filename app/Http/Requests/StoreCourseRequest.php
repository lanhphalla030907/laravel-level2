<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:courses,code'],
            'description' => ['nullable', 'string'],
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
