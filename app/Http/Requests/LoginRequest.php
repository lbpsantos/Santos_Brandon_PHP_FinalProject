<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * LoginRequest validates login form data
 * Ensures username and password are provided
 * Used by AuthController for login validation
 */
class LoginRequest extends FormRequest
{
    /**
     * Determine if user is authorized to make this request
     * Login is available to all users (guest and authenticated)
     * 
     * @return bool Always returns true
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get validation rules for login
     * Both username and password are required strings
     * 
     * @return array Array of validation rules
     */
    public function rules(): array
    {
        return [
            'username' => 'required|string',
            'password' => 'required|string',
        ];
    }

    /**
     * Get custom error messages for validation
     * 
     * @return array Array of custom error messages
     */
    public function messages(): array
    {
        return [
            'username.required' => 'Username is required.',
            'password.required' => 'Password is required.',
        ];
    }
}
