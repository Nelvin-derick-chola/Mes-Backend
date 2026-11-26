<?php

namespace App\Http\Requests\SectionItem;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSectionItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * 
     * 🔥 Authorization is handled by Policies in the Controller.
     * The Controller will call: $this->authorize('create', SectionItem::class);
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
        return [
            'key' => [
                'required',
                'string',
                'max:100',
                'min:2',
                'regex:/^[a-z0-9-_]+$/',
                Rule::unique('section_items', 'key'),
            ],
            'name' => [
                'required',
                'string',
                'max:255',
                'min:2',
            ],
            'type' => [
                'required',
                'string',
                'max:100',
            ],
            'value' => [
                'nullable',
                'string',
                'max:65535', // Text limit for JSON storage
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
            'key.required' => 'The item key is required.',
            'key.unique' => 'This key is already in use. Please choose another.',
            'key.regex' => 'The key may only contain lowercase letters, numbers, hyphens, and underscores.',
            'key.min' => 'The key must be at least 2 characters.',
            'name.required' => 'The item name is required.',
            'name.min' => 'The item name must be at least 2 characters.',
            'type.required' => 'The item type is required.',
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

        // 🔥 Auto-generate key from name if not provided
        if (!$this->has('key') || empty($this->input('key'))) {
            if ($this->has('name') && !empty($this->input('name'))) {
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

        // 🔥 Set default values if not provided
        if (!$this->has('is_active')) {
            $this->merge(['is_active' => true]);
        }

        // 🔥 Ensure settings is an array
        if (!$this->has('settings') || !is_array($this->input('settings'))) {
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
        $this->merge(['settings' => $settings]);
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