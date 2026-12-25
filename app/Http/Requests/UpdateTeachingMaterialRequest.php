<?php

namespace App\Http\Requests;

class UpdateTeachingMaterialRequest extends \Illuminate\Foundation\Http\FormRequest
{
    use TeachingMaterialRules;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return array_merge($this->materialRules(), [
            'file' => ['nullable', 'file', 'mimes:pdf,docx,pptx,zip', 'max:10240'],
        ]);
    }
}
