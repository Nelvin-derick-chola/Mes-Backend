<?php

namespace App\Http\Requests\Setting;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            //Accept any value type (string, boolean, integer, float, array, null)
            'value' => [
                'present', // Must be present (can be null)
            ],
            'group' => [
                'nullable',
                'string',
                'max:100',
                'regex:/^[a-z0-9_-]+$/i', // Only alphanumeric, dash, underscore
            ],
            'type' => [
                'nullable',
                'string',
                'in:string,boolean,integer,float,json,array',
            ],
            'is_public' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'value.present' => 'The setting value must be provided (use null to clear it).',
            'group.string' => 'The group must be a text string.',
            'group.max' => 'The group must not exceed 100 characters.',
            'group.regex' => 'The group may only contain letters, numbers, hyphens, and underscores.',
            'type.in' => 'The type must be one of: string, boolean, integer, float, json, array.',
            'is_public.boolean' => 'The public status must be true or false.',
        ];
    }

    protected function prepareForValidation(): void
    {
        //Trim group if present
        if ($this->has('group') && $this->input('group') !== null) {
            $this->merge([
                'group' => trim($this->input('group')),
            ]);
        }

        //Convert is_public string to boolean
        if ($this->has('is_public')) {
            $value = $this->input('is_public');
            if (is_string($value)) {
                $value = filter_var($value, FILTER_VALIDATE_BOOLEAN);
            }
            $this->merge(['is_public' => (bool) $value]);
        }
    }


    public function attributes(): array
    {
        return [
            'value' => 'setting value',
            'group' => 'group',
            'type' => 'type',
            'is_public' => 'public status',
        ];
    }
    
    protected function stopOnFirstFailure(): bool
    {
        return false;
    }
}