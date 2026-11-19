<?php

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255', // Change to 'name' if your column is named 'name'
            'code' => 'required|string|max:50|unique:courses,code',
            'description' => 'nullable|string',
            // Add any other columns from your courses migration (e.g., 'duration' => 'nullable|integer')
        ];
    }
}