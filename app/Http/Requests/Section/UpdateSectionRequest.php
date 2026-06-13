<?php

namespace App\Http\Requests\Section;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    
    public function rules(): array
    {
        $section = $this->route('section');
        
        return [
            'key' => ['nullable', 'string', 'max:100', Rule::unique('sections', 'key')->where('page_id', $section->page_id)->ignore($section->id)],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'order' => ['nullable', 'integer', 'min:0'],
            'settings' => ['nullable', 'array'],
            'is_active' => ['nullable', 'boolean'],
            'is_sticky' => ['nullable', 'boolean'],
            'background_color' => ['nullable', 'string', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
            'text_color' => ['nullable', 'string', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
            'custom_css' => ['nullable', 'array'],
        ];
    }
}