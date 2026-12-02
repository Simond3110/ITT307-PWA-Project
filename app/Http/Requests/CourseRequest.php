<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:10', Rule::unique('courses', 'code')->ignore($this->route('course'))],
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'prerequisites' => 'nullable|string',
            'credits' => 'required|integer|min:1',
        ];
    }
}