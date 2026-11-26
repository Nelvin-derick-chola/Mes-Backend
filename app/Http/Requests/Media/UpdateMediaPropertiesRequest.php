<?php

namespace App\Http\Requests\Media;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMediaPropertiesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'custom_properties' => [
                'required',
                'array',
            ],
            'custom_properties.alt_text' => [
                'nullable',
                'string',
                'max:255',
            ],
            'custom_properties.title' => [
                'nullable',
                'string',
                'max:255',
            ],
            'custom_properties.caption' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'custom_properties.folder' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9_\/-]+$/i',
            ],
            'custom_properties.order' => [
                'nullable',
                'integer',
                'min:0',
                'max:9999',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'custom_properties.required' => 'Please provide the custom properties.',
            'custom_properties.array' => 'The custom properties must be a valid array.',
            'custom_properties.alt_text.max' => 'The alt text must not exceed 255 characters.',
            'custom_properties.title.max' => 'The title must not exceed 255 characters.',
            'custom_properties.caption.max' => 'The caption must not exceed 1000 characters.',
            'custom_properties.folder.regex' => 'The folder path contains invalid characters.',
            'custom_properties.order.integer' => 'The order must be a number.',
            'custom_properties.order.min' => 'The order must be at least 0.',
        ];
    }

    protected function prepareForValidation(): void
    {
        //Trim string values inside custom_properties
        if ($this->has('custom_properties') && is_array($this->input('custom_properties'))) {
            $props = $this->input('custom_properties');

            foreach (['alt_text', 'title', 'caption', 'folder'] as $key) {
                if (isset($props[$key]) && is_string($props[$key])) {
                    $props[$key] = trim($props[$key]);
                }
            }

            $this->merge(['custom_properties' => $props]);
        }
    }

    public function attributes(): array
    {
        return [
            'custom_properties' => 'custom properties',
            'custom_properties.alt_text' => 'alt text',
            'custom_properties.title' => 'title',
            'custom_properties.caption' => 'caption',
            'custom_properties.folder' => 'folder',
            'custom_properties.order' => 'order',
        ];
    }

    protected function stopOnFirstFailure(): bool
    {
        return false;
    }
}