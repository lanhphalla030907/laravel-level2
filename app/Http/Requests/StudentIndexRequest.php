<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'per_page' => 'sometimes|integer|min:1|max:100',
            'search' => 'sometimes|string',
            'status' => 'sometimes|in:active,inactive',
            'sort_by' => 'sometimes|in:name,email,created_at',
            'sort_order' => 'sometimes|in:asc,desc',
        ];
    }
}