<?php

namespace App\Http\Requests;

class StoreTeachingMaterialRequest extends \Illuminate\Foundation\Http\FormRequest
{
    use TeachingMaterialRules;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return array_merge($this->materialRules(), [
            'file' => ['required', 'file', 'mimes:pdf,docx,pptx,zip', 'max:10240'],
        ]);
    }
}
