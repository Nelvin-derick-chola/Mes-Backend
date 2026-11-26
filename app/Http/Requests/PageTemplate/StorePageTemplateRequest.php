<?php

namespace App\Http\Requests\PageTemplate;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePageTemplateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * 
     * 🔥 Authorization is handled by Policies in the Controller.
     * The Controller will call: $this->authorize('create', PageTemplate::class);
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
            'name' => [
                'required',
                'string',
                'max:255',
                'min:2',
            ],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'min:2',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('page_templates', 'slug'),
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'settings' => [
                'nullable',
                'array',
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
            'name.required' => 'The template name is required.',
            'name.min' => 'The template name must be at least 2 characters.',
            'slug.unique' => 'This slug is already in use. Please choose another.',
            'slug.regex' => 'The slug may only contain lowercase letters, numbers, and hyphens.',
            'slug.min' => 'The slug must be at least 2 characters.',
            'description.max' => 'The description must not exceed 1000 characters.',
            'settings.array' => 'Settings must be a valid array.',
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
            'name' => $this->input('name') ? trim($this->input('name')) : null,
            'slug' => $this->input('slug') ? trim(strtolower($this->input('slug'))) : null,
            'description' => $this->input('description') ? trim($this->input('description')) : null,
        ]);

        // 🔥 Auto-generate slug from name if not provided
        if (!$this->has('slug') || empty($this->input('slug'))) {
            if ($this->has('name') && !empty($this->input('name'))) {
                $this->merge([
                    'slug' => \Illuminate\Support\Str::slug($this->input('name')),
                ]);
            }
        }

        // 🔥 Set default values if not provided
        if (!$this->has('is_active')) {
            $this->merge(['is_active' => true]);
        }

        // 🔥 Ensure settings is an array
        if (!$this->has('settings') || !is_array($this->input('settings'))) {
            $this->merge(['settings' => []]);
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
            'name' => 'template name',
            'slug' => 'URL slug',
            'description' => 'description',
            'settings' => 'settings',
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