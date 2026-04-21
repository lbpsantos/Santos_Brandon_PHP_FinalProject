<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * ProgramRequest validates program creation and update data
 * Ensures program code is unique and data is within constraints
 * Staff and admin only - used by ProgramController
 */
class ProgramRequest extends FormRequest
{
    /**
     * Determine if user is authorized to make this request
     * Only staff and admin can create/update programs
     * Middleware already ensures authentication and role
     * 
     * @return bool True if user can manage academics
     */
    public function authorize(): bool
    {
        return auth()->user()->canManageAcademics();
    }

    /**
     * Get validation rules for program
     * Code must be unique, title max 100 chars
     * Years must be between 1 and 10
     * 
     * @return array Array of validation rules
     */
    public function rules(): array
    {
        return [
            'code' => 'required|string|max:20|unique:program,code' . ($this->program ? ',' . $this->program->program_id . ',program_id' : ''),
            'title' => 'required|string|max:100',
            'years' => 'required|integer|min:1|max:10',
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
            'code.required' => 'Program code is required.',
            'code.unique' => 'Program code is already used.',
            'title.required' => 'Program title is required.',
            'years.required' => 'Number of years is required.',
            'years.integer' => 'Number of years must be a valid number.',
        ];
    }
}
