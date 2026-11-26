<?php

namespace App\Http\Requests\ServiceCategory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * 
     * 🔥 Authorization is handled by Policies in the Controller.
     * The Controller will call: $this->authorize('update', $serviceCategory);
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
        $category = $this->route('service_category');
        $id = $category?->id;

        return [
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:100',
                'min:2',
                Rule::unique('service_categories', 'name')
                    ->ignore($id)
                    ->whereNull('deleted_at'),
            ],
            'slug' => [
                'sometimes',
                'nullable',
                'string',
                'max:120',
                'min:2',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('service_categories', 'slug')
                    ->ignore($id)
                    ->whereNull('deleted_at'),
            ],
            'description' => [
                'nullable',
                'string',
                'max:500',
            ],
            'icon' => [
                'nullable',
                'string',
                'max:50',
            ],
            'color' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/',
            ],
            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
                'max:9999',
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
            'show_on_homepage' => [
                'nullable',
                'boolean',
            ],
            'meta_data' => [
                'nullable',
                'array',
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
            'name.required' => 'The category name is required.',
            'name.unique' => 'This name is already taken. Please use a different name.',
            'name.max' => 'The category name must not exceed 100 characters.',
            'name.min' => 'The category name must be at least 2 characters.',
            'slug.regex' => 'The slug may only contain lowercase letters, numbers, and hyphens.',
            'slug.unique' => 'This slug is already taken. Please use a different one.',
            'slug.max' => 'The slug must not exceed 120 characters.',
            'slug.min' => 'The slug must be at least 2 characters.',
            'description.max' => 'The description must not exceed 500 characters.',
            'icon.max' => 'The icon name must not exceed 50 characters.',
            'color.regex' => 'Please enter a valid hex color code (e.g., #22c55e or #2c3e50).',
            'sort_order.integer' => 'The sort order must be a number.',
            'sort_order.min' => 'The sort order must be at least 0.',
            'is_active.boolean' => 'The active status must be true or false.',
            'show_on_homepage.boolean' => 'The homepage display status must be true or false.',
            'meta_data.array' => 'The meta data must be a valid array.',
        ];
    }

    //Prepare the data for validation.
    protected function prepareForValidation(): void
    {
        // 🔥 Trim string inputs
        $this->merge([
            'name' => $this->input('name') ? trim($this->input('name')) : null,
            'slug' => $this->input('slug') ? trim(strtolower($this->input('slug'))) : null,
            'description' => $this->input('description') ? trim($this->input('description')) : null,
            'icon' => $this->input('icon') ? trim($this->input('icon')) : null,
            'color' => $this->input('color') ? trim($this->input('color')) : null,
        ]);

        // 🔥 Auto-generate slug from name if not provided
        if (empty($this->input('slug')) && $this->has('name') && !empty($this->input('name'))) {
            $this->merge([
                'slug' => \Illuminate\Support\Str::slug($this->input('name')),
            ]);
        }

        // 🔥 Convert boolean strings to actual booleans
        $booleanFields = ['is_active', 'show_on_homepage'];
        foreach ($booleanFields as $field) {
            if ($this->has($field)) {
                $value = $this->input($field);
                if (is_string($value)) {
                    $value = filter_var($value, FILTER_VALIDATE_BOOLEAN);
                }
                $this->merge([$field => (bool) $value]);
            }
        }

        // 🔥 Clean up meta_data - remove null/empty values
        if ($this->has('meta_data') && is_array($this->input('meta_data'))) {
            $this->merge([
                'meta_data' => array_filter($this->input('meta_data'), function ($value) {
                    return !is_null($value) && $value !== '';
                }),
            ]);
        }

        // 🔥 Ensure meta_data is an array if provided
        if ($this->has('meta_data') && !is_array($this->input('meta_data'))) {
            $this->merge(['meta_data' => []]);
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
            'name' => 'category name',
            'slug' => 'URL slug',
            'description' => 'description',
            'icon' => 'icon',
            'color' => 'color code',
            'sort_order' => 'sort order',
            'is_active' => 'active status',
            'show_on_homepage' => 'homepage display status',
            'meta_data' => 'meta data',
        ];
    }

    //Stop validating on the first failure.
    protected function stopOnFirstFailure(): bool
    {
        return false;
    }
}