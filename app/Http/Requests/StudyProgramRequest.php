<?php

namespace App\Http\Requests;

use App\Models\StudyProgram;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $program = $this->route('studyProgram');
        $ignoreId = $program instanceof StudyProgram ? $program->getKey() : $program;

        return [
            'code' => ['required', 'string', 'max:20', Rule::unique('study_programs', 'code')->ignore($ignoreId)],
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:180', Rule::unique('study_programs', 'slug')->ignore($ignoreId)],
            'degree' => ['required', 'string', Rule::in(StudyProgram::DEGREES)],
            'accreditation' => ['nullable', 'string', 'max:30'],
            'faculty' => ['required', 'string', 'max:150'],
            'summary' => ['required', 'string'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
