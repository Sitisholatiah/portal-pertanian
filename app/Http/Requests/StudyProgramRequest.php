<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'alpha_dash', 'max:160', Rule::unique('study_programs', 'slug')->ignore($this->route('program'))],
            'degree' => ['required', Rule::in(['D3', 'D4', 'S1', 'S2'])],
            'head' => ['nullable', 'string', 'max:150'],
            'accreditation' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
            'curriculum' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
