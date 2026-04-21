<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * UpdateUserRequest validates user update data
 * Ensures username remains unique during updates
 * Admin only - used by UserController@update
 */
class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if user is authorized to make this request
     * Only admin users can update users
     * Middleware already ensures authentication and admin role
     * 
     * @return bool True if user is admin
     */
    public function authorize(): bool
    {
        return auth()->user()->isAdmin();
    }

    /**
     * Get validation rules for user update
     * Username must be unique except for current user
     * Account type restricted to non-admin roles (staff, teacher, student)
     * Admin accounts cannot be changed or created through this form
     * 
     * @return array Array of validation rules
     */
    public function rules(): array
    {
        return [
            'username' => 'required|string|min:3|max:50|unique:users,username,' . $this->user->id,
            'account_type' => 'required|in:staff,teacher,student',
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
            'username.unique' => 'Username is already taken.',
            'account_type.required' => 'Account type is required.',
            'account_type.in' => 'Invalid account type. Only staff, teacher, and student accounts can be assigned.',
        ];
    }
}
