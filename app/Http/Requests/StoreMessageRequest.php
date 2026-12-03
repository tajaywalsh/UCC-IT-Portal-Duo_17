<?php

/**
 * Source-file documentation:
 * app/Http/Requests/StoreMessageRequest.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Implements the StoreMessageRequest class used by this application.
 */
class StoreMessageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:150',
            'message' => 'required|string',
        ];
    }
}
