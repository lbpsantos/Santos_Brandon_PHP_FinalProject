<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * SubjectRequest validates subject creation and update data
 * Ensures subject code is unique and data is within constraints
 * Staff and admin only - used by SubjectController
 */
class SubjectRequest extends FormRequest
{
    /**
     * Determine if user is authorized to make this request
     * Only staff and admin can create/update subjects
     * Middleware already ensures authentication and role
     * 
     * @return bool True if user can manage academics
     */
    public function authorize(): bool
    {
        return auth()->user()->canManageAcademics();
    }

    /**
     * Get validation rules for subject
     * Code must be unique, title max 100 chars
     * Unit must be between 1 and 10
     * 
     * @return array Array of validation rules
     */
    public function rules(): array
    {
        return [
            'code' => 'required|string|max:20|unique:subject,code' . ($this->subject ? ',' . $this->subject->subject_id . ',subject_id' : ''),
            'title' => 'required|string|max:100',
            'unit' => 'required|integer|min:1|max:10',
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
            'code.required' => 'Subject code is required.',
            'code.unique' => 'Subject code is already used.',
            'title.required' => 'Subject title is required.',
            'unit.required' => 'Unit is required.',
            'unit.integer' => 'Unit must be a valid number.',
            'unit.min' => 'Unit must be greater than 0.',
        ];
    }
}
