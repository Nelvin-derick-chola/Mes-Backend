<?php

namespace App\Http\Requests\TeamCategory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTeamCategoryRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    //Get the validation rules that apply to the request.
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'min:2',
                Rule::unique('team_categories', 'name')->whereNull('deleted_at'),
            ],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'min:2',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('team_categories', 'slug')->whereNull('deleted_at'),
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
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
            'show_on_homepage' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    //Get custom messages for validator errors.
    public function messages(): array
    {
        return [
            'name.required' => 'The category name is required.',
            'name.unique' => 'This name is already taken. Please use a different name.',
            'name.max' => 'The category name must not exceed 255 characters.',
            'name.min' => 'The category name must be at least 2 characters.',
            'slug.unique' => 'This slug is already taken. Please use a different one.',
            'slug.regex' => 'The slug may only contain lowercase letters, numbers, and hyphens.',
            'slug.min' => 'The slug must be at least 2 characters.',
            'slug.max' => 'The slug must not exceed 255 characters.',
            'description.max' => 'The description must not exceed 1000 characters.',
            'order.integer' => 'The order must be a number.',
            'order.min' => 'The order must be at least 0.',
            'is_active.boolean' => 'The active status must be true or false.',
            'show_on_homepage.boolean' => 'The homepage display status must be true or false.',
        ];
    }

    //Prepare the data for validation.
    protected function prepareForValidation(): void
    {
        //Trim string inputs
        $this->merge([
            'name' => $this->input('name') ? trim($this->input('name')) : null,
            'slug' => $this->input('slug') ? trim(strtolower($this->input('slug'))) : null,
            'description' => $this->input('description') ? trim($this->input('description')) : null,
        ]);

        //Auto-generate slug from name if not provided
        if (empty($this->input('slug')) && $this->has('name') && !empty($this->input('name'))) {
            $this->merge([
                'slug' => \Illuminate\Support\Str::slug($this->input('name')),
            ]);
        }

        //Convert boolean fields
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

        //Set default values if not provided
        if (!$this->has('is_active') || $this->input('is_active') === null) {
            $this->merge(['is_active' => true]);
        }
        if (!$this->has('show_on_homepage') || $this->input('show_on_homepage') === null) {
            $this->merge(['show_on_homepage' => false]);
        }
    }

    //Get the error messages for the defined validation rules.
    public function attributes(): array
    {
        return [
            'name' => 'category name',
            'slug' => 'URL slug',
            'description' => 'description',
            'order' => 'display order',
            'is_active' => 'active status',
            'show_on_homepage' => 'homepage display status',
        ];
    }

    //Stop validating on the first failure.
    protected function stopOnFirstFailure(): bool
    {
        return false;
    }
}