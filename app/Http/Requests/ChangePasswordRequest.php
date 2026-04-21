<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * ChangePasswordRequest validates password change form data
 * Ensures new password meets security requirements
 * Used by PasswordController for password change validation
 */
class ChangePasswordRequest extends FormRequest
{
    /**
     * Determine if user is authorized to make this request
     * Middleware already ensures user is authenticated
     * 
     * @return bool Always true since middleware protects this route
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get validation rules for password change
     * Current password is required, new password must be confirmed
     * 
     * @return array Array of validation rules
     */
    public function rules(): array
    {
        return [
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6|confirmed',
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
            'current_password.required' => 'Current password is required.',
            'new_password.required' => 'New password is required.',
            'new_password.min' => 'New password must be at least 6 characters.',
            'new_password.confirmed' => 'Password confirmation does not match.',
        ];
    }
}
