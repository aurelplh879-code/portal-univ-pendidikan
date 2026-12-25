<?php

namespace App\Http\Requests;

use App\Models\TeachingMaterial;
use Illuminate\Validation\Rule;

trait TeachingMaterialRules
{
    protected function materialRules(): array
    {
        $material = $this->route('teachingMaterial');
        $ignoreId = $material instanceof TeachingMaterial ? $material->getKey() : $material;

        return [
            'study_program_id' => ['required', 'integer', 'exists:study_programs,id'],
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', Rule::unique('teaching_materials', 'slug')->ignore($ignoreId)],
            'course_name' => ['required', 'string', 'max:150'],
            'course_code' => ['nullable', 'string', 'max:30'],
            'author_name' => ['required', 'string', 'max:120'],
            'material_type' => ['required', 'string', Rule::in(TeachingMaterial::MATERIAL_TYPES)],
            'academic_year' => ['required', 'string', 'max:20'],
            'semester' => ['required', 'string', Rule::in(TeachingMaterial::SEMESTERS)],
            'description' => ['required', 'string'],
            'status' => ['required', 'string', Rule::in(TeachingMaterial::STATUSES)],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
