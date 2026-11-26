<?php

namespace App\Http\Requests\SectionItem;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSectionItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * 
     * 🔥 Authorization is handled by Policies in the Controller.
     * The Controller will call: $this->authorize('update', $sectionItem);
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $sectionItem = $this->route('sectionItem');

        return [
            'key' => [
                'sometimes',
                'string',
                'max:100',
                'min:2',
                'regex:/^[a-z0-9-_]+$/',
                Rule::unique('section_items', 'key')->ignore($sectionItem?->id),
            ],
            'name' => [
                'sometimes',
                'string',
                'max:255',
                'min:2',
            ],
            'type' => [
                'sometimes',
                'string',
                'max:100',
            ],
            'value' => [
                'nullable',
                'string',
                'max:65535',
            ],
            'text' => [
                'nullable',
                'string',
                'max:65535',
            ],
            'settings' => [
                'nullable',
                'array',
            ],
            'order' => [
                'nullable',
                'integer',
                'min:0',
                'max:9999',
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'key.unique' => 'This key is already in use. Please choose another.',
            'key.regex' => 'The key may only contain lowercase letters, numbers, hyphens, and underscores.',
            'key.min' => 'The key must be at least 2 characters.',
            'name.min' => 'The item name must be at least 2 characters.',
            'name.max' => 'The name must not exceed 255 characters.',
            'value.max' => 'The value exceeds the maximum length.',
            'settings.array' => 'Settings must be a valid array.',
            'order.integer' => 'The order must be a number.',
            'order.min' => 'The order must be at least 0.',
            'is_active.boolean' => 'The active status must be true or false.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // 🔥 Trim string inputs
        $this->merge([
            'key' => $this->input('key') ? trim($this->input('key')) : null,
            'name' => $this->input('name') ? trim($this->input('name')) : null,
            'type' => $this->input('type') ? trim($this->input('type')) : null,
            'value' => $this->input('value') ? trim($this->input('value')) : null,
            'text' => $this->input('text') ? trim($this->input('text')) : null,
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
        if ($this->has('is_active')) {
            $this->merge([
                'is_active' => filter_var($this->input('is_active'), FILTER_VALIDATE_BOOLEAN),
            ]);
        }

        // 🔥 Ensure settings is an array if provided
        if ($this->has('settings') && !is_array($this->input('settings'))) {
            $this->merge(['settings' => []]);
        }

        // 🔥 Move any custom fields into settings if they exist
        $customFields = ['is_active', 'is_sticky', 'background_color', 'text_color', 'custom_css'];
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
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'key' => 'item key',
            'name' => 'item name',
            'type' => 'item type',
            'value' => 'item value',
            'text' => 'item text',
            'settings' => 'settings',
            'order' => 'display order',
            'is_active' => 'active status',
        ];
    }

    /**
     * Stop validating on the first failure.
     */
    protected function stopOnFirstFailure(): bool
    {
        return false;
    }
}