<?php

namespace App\Http\Requests\SectionType;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSectionTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'key' => [
                'required',
                'string',
                'max:100',
                'min:2',
                'regex:/^[a-z0-9-_]+$/',
                Rule::unique('section_types', 'key'),
            ],
            'name' => [
                'required',
                'string',
                'max:255',
                'min:2',
            ],
            'icon' => [
                'nullable',
                'string',
                'max:100',
            ],
            'description' => [
                'nullable',
                'string',
                'max:500',
            ],
            'fields' => [
                'nullable',
                'array',
            ],
            'settings' => [
                'nullable',
                'array',
            ],
            'item_fields' => [
                'nullable',
                'array',
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'key.required' => 'The type key is required.',
            'key.unique' => 'This key is already in use.',
            'key.regex' => 'The key may only contain lowercase letters, numbers, hyphens, and underscores.',
            'key.min' => 'The key must be at least 2 characters.',
            'name.required' => 'The type name is required.',
            'name.min' => 'The type name must be at least 2 characters.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'key' => $this->input('key') ? trim($this->input('key')) : null,
            'name' => $this->input('name') ? trim($this->input('name')) : null,
        ]);

        if (!$this->has('key') || empty($this->input('key'))) {
            if ($this->has('name') && !empty($this->input('name'))) {
                $this->merge([
                    'key' => \Illuminate\Support\Str::slug($this->input('name')),
                ]);
            }
        }

        if (!$this->has('is_active')) {
            $this->merge(['is_active' => true]);
        }

        if (!$this->has('fields') || !is_array($this->input('fields'))) {
            $this->merge(['fields' => []]);
        }

        if (!$this->has('settings') || !is_array($this->input('settings'))) {
            $this->merge(['settings' => []]);
        }

        if (!$this->has('item_fields') || !is_array($this->input('item_fields'))) {
            $this->merge(['item_fields' => []]);
        }
    }

    public function attributes(): array
    {
        return [
            'key' => 'type key',
            'name' => 'type name',
            'icon' => 'icon',
            'description' => 'description',
            'fields' => 'fields',
            'settings' => 'settings',
            'item_fields' => 'item fields',
            'is_active' => 'active status',
        ];
    }
}

