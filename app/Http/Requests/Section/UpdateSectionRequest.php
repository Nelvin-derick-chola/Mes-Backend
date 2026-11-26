<?php

namespace App\Http\Requests\Section;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSectionRequest extends FormRequest
{
     //Determine if the user is authorized to make this request.
     //Authorization is handled by Policies in the Controller.
     // The Controller will call: $this->authorize('update', $section);     
    public function authorize(): bool
    {
        return true;
    }
    //Get the validation rules that apply to the request.
    //@return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
    public function rules(): array
    {
        $section = $this->route('section');

        return [
            'page_id' => [
                'sometimes',
                'integer',
                'exists:pages,id',
            ],
            'section_type_id' => [
                'sometimes',
                'integer',
                'exists:section_types,id',
            ],
            'key' => [
                'nullable',
                'string',
                'max:100',
                'min:2',
                'regex:/^[a-z0-9-_]+$/',
                Rule::unique('sections', 'key')
                    ->where('page_id', $section->page_id ?? $this->input('page_id'))
                    ->ignore($section->id),
            ],
            'name' => [
                'sometimes',
                'string',
                'max:255',
                'min:2',
            ],
            'type' => [
                'nullable',
                'string',
                'max:100',
            ],
            'order' => [
                'nullable',
                'integer',
                'min:0',
                'max:9999',
            ],
            'settings' => [
                'nullable',
                'array',
            ],
            'content' => [
                'nullable',
                'array',
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
            // 🔥 Custom fields for specific section types
            'is_sticky' => [
                'nullable',
                'boolean',
            ],
            'background_color' => [
                'nullable',
                'string',
                'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/',
            ],
            'text_color' => [
                'nullable',
                'string',
                'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/',
            ],
            'custom_css' => [
                'nullable',
                'array',
            ],
        ];
    }
    //Get custom messages for validator errors.
     //@return array<string, string>
    public function messages(): array
    {
        return [
            'page_id.exists' => 'The selected page does not exist.',
            'section_type_id.exists' => 'The selected section type does not exist.',
            'key.unique' => 'This section key is already in use on this page.',
            'key.regex' => 'The key may only contain lowercase letters, numbers, hyphens, and underscores.',
            'key.min' => 'The key must be at least 2 characters.',
            'name.required' => 'The section name is required.',
            'name.min' => 'The section name must be at least 2 characters.',
            'order.integer' => 'The order must be a number.',
            'order.min' => 'The order must be at least 0.',
            'is_active.boolean' => 'The active status must be true or false.',
            'is_sticky.boolean' => 'The sticky status must be true or false.',
            'background_color.regex' => 'Please enter a valid hex color code (e.g., #FFFFFF or #FFF).',
            'text_color.regex' => 'Please enter a valid hex color code (e.g., #FFFFFF or #FFF).',
            'custom_css.array' => 'Custom CSS must be a valid array.',
        ];
    }

     //Prepare the data for validation.
    protected function prepareForValidation(): void
    {
        // 🔥 Trim string inputs
        $this->merge([
            'key' => $this->input('key') ? trim($this->input('key')) : null,
            'name' => $this->input('name') ? trim($this->input('name')) : null,
            'type' => $this->input('type') ? trim($this->input('type')) : null,
        ]);

        // 🔥 If key is empty but name is provided, auto-generate key from name
        if ($this->has('name') && !empty($this->input('name'))) {
            if (!$this->has('key') || empty($this->input('key'))) {
                $this->merge([
                    'key' => \Illuminate\Support\Str::slug($this->input('name')),
                ]);
            }
        }

        // 🔥 Convert boolean fields
        $booleanFields = ['is_active', 'is_sticky'];
        foreach ($booleanFields as $field) {
            if ($this->has($field)) {
                $this->merge([
                    $field => filter_var($this->input($field), FILTER_VALIDATE_BOOLEAN),
                ]);
            }
        }

        // 🔥 Ensure settings is an array if provided
        if ($this->has('settings') && !is_array($this->input('settings'))) {
            $this->merge(['settings' => []]);
        }

        // 🔥 Ensure content is an array if provided
        if ($this->has('content') && !is_array($this->input('content'))) {
            $this->merge(['content' => []]);
        }

        // 🔥 Store custom fields in settings if they exist and are not null
        $customFields = ['is_sticky', 'background_color', 'text_color', 'custom_css'];
        $settings = $this->input('settings', []);
        foreach ($customFields as $field) {
            if ($this->has($field) && $this->input($field) !== null) {
                $settings[$field] = $this->input($field);
            }
        }
        // Only merge settings if we have custom fields to store, or if settings was originally provided
        if (!empty($settings) || $this->has('settings')) {
            $this->merge(['settings' => $settings]);
        }

        // 🔥 If page_id is being updated, ensure the key uniqueness check uses the new page_id
        // This is handled in the rules using $section->page_id or fallback to input.
    }

    //Get the error messages for the defined validation rules.
    //@return array<string, string>
    public function attributes(): array
    {
        return [
            'page_id' => 'page',
            'section_type_id' => 'section type',
            'key' => 'section key',
            'name' => 'section name',
            'type' => 'section type',
            'order' => 'display order',
            'settings' => 'settings',
            'content' => 'content',
            'is_active' => 'active status',
            'is_sticky' => 'sticky status',
            'background_color' => 'background color',
            'text_color' => 'text color',
            'custom_css' => 'custom CSS',
        ];
    }

    //Stop validating on the first failure.
    protected function stopOnFirstFailure(): bool
    {
        return false;
    }
}