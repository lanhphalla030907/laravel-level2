<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email'],
            'age' => ['nullable', 'integer', 'min:1', 'max:120'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => 'Please enter the student name.',
            'email.required' => 'Please enter the student email.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'age.integer' => 'Age must be a whole number.',
            'age.min' => 'Age must be at least 1.',
            'age.max' => 'Age cannot be greater than 120.',
            'photo.image' => 'The photo must be an image file.',
            'photo.max' => 'The photo must not be larger than 2 MB.',
        ];
    }
}
