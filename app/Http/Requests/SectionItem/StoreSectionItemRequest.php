<?php

namespace App\Http\Requests\SectionItem;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSectionItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    
    public function rules(): array
    {
        return [
            'section_id' => ['required', 'exists:sections,id'],
            'key' => ['required', 'string', 'max:100', Rule::unique('section_items', 'key')->where('section_id', $this->section_id)],
            'value' => ['nullable'],
            'type' => ['required', 'string', 'in:text,textarea,image,url,email,json,html,boolean,integer,float'],
            'order' => ['nullable', 'integer', 'min:0'],
            'settings' => ['nullable', 'array'],
        ];
    }
}