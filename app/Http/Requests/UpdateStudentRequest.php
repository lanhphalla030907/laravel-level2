<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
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
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($this->route('id')),
            ],
            'age' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:120'],
            'photo' => ['sometimes', 'nullable', 'image', 'max:2048'],
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => 'Please enter the student name.',
            'name.string' => 'Student name must be text.',
            'name.max' => 'Student name cannot exceed 255 characters.',

            'email.required' => 'Please enter the student email.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'email.max' => 'Email cannot exceed 255 characters.',

            'age.integer' => 'Age must be a whole number.',
            'age.min' => 'Age must be at least 1.',
            'age.max' => 'Age cannot be greater than 120.',

            'photo.image' => 'The photo must be an image file.',
            'photo.max' => 'The photo must not be larger than 2 MB.',
        ];
    }
}
