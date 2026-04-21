<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * StoreUserRequest validates new user creation data
 * Ensures username is unique and password meets requirements
 * Admin only - used by UserController@store
 */
class StoreUserRequest extends FormRequest
{
    /**
     * Determine if user is authorized to make this request
     * Only admin users can create new users
     * Middleware already ensures authentication and admin role
     * 
     * @return bool True if user is admin
     */
    public function authorize(): bool
    {
        return auth()->user()->isAdmin();
    }

    /**
     * Get validation rules for user creation
     * Username must be unique, password must be confirmed
     * Account type restricted to non-admin roles (staff, teacher, student)
     * 
     * @return array Array of validation rules
     */
    public function rules(): array
    {
        return [
            'username' => 'required|string|min:3|max:50|unique:users',
            'password' => 'required|string|min:6|confirmed',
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
            'password.required' => 'Password is required.',
            'password.confirmed' => 'Passwords do not match.',
            'account_type.required' => 'Account type is required.',
            'account_type.in' => 'Invalid account type. Only staff, teacher, and student accounts can be created here.',
        ];
    }
}
