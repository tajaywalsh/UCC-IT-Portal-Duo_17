<?php

/**
 * Source-file documentation:
 * app/Http/Requests/CourseRequest.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Implements the CourseRequest class used by this application.
 */
class CourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->is_admin;
    }

    /**
     * Get the validation rules.
     */
    public function rules(): array
    {
        $course = $this->route('course');

        return [
            'code' => [
                'required',
                'string',
                'max:6',
                Rule::unique('courses', 'code')->ignore($course),
            ],

            'name' => 'required|string|max:100',

            'credits' => 'required|integer|min:1',

            'prerequisites' => 'nullable|string|max:255',

            'description' => 'required|string',
        ];
    }
}
