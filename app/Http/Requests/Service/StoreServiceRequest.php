<?php

namespace App\Http\Requests\Service;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreServiceRequest extends FormRequest
{
    //determine if the user is authorized to make this request.
    //Authorization is handled by Policies in the Controller.
    //The Controller will call: $this->authorize('create', Service::class);
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            // Core fields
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
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('services', 'slug')->whereNull('deleted_at'),
            ],
            'short_description' => [
                'nullable',
                'string',
                'max:500',
            ],
            'description' => [
                'required',
                'string',
                'min:10',
                'max:5000',
            ],

            // Media & Icons
            'icon' => [
                'nullable',
                'string',
                'max:50',
            ],
            'image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:5120', // 5MB
            ],
            'banner_image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:5120',
            ],

            // 🔥 Changed from UUID to ID
            'service_category_id' => [
                'required',
                'integer',
                'exists:service_categories,id',
            ],

            // Features (array of strings)
            'features' => [
                'nullable',
                'array',
            ],
            'features.*' => [
                'string',
                'max:255',
            ],

            // Order & Status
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
            'is_featured' => [
                'nullable',
                'boolean',
            ],
            'show_on_homepage' => [
                'nullable',
                'boolean',
            ],
            'show_on_services_page' => [
                'nullable',
                'boolean',
            ],

            // Metadata
            'meta_data' => [
                'nullable',
                'array',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            // Name
            'name.required' => 'The service name is required.',
            'name.min' => 'The service name must be at least 2 characters.',
            'name.max' => 'The service name must not exceed 255 characters.',

            // Slug
            'slug.regex' => 'The slug may only contain lowercase letters, numbers, and hyphens.',
            'slug.unique' => 'This slug is already taken. Please use a different one.',
            'slug.min' => 'The slug must be at least 2 characters.',
            'slug.max' => 'The slug must not exceed 255 characters.',

            // Description
            'description.required' => 'The service description is required.',
            'description.min' => 'The description must be at least 10 characters.',
            'description.max' => 'The description must not exceed 5000 characters.',
            'short_description.max' => 'The short description must not exceed 500 characters.',

            // Category
            'service_category_id.required' => 'Please select a category.',
            'service_category_id.exists' => 'The selected category does not exist.',

            // Images
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'The image must be a JPEG, PNG, JPG, or WEBP file.',
            'image.max' => 'The image must not exceed 5MB.',
            'banner_image.image' => 'The file must be an image.',
            'banner_image.mimes' => 'The banner image must be a JPEG, PNG, JPG, or WEBP file.',
            'banner_image.max' => 'The banner image must not exceed 5MB.',

            // Features
            'features.array' => 'Features must be a list of service features.',
            'features.*.string' => 'Each feature must be a text string.',
            'features.*.max' => 'Each feature must not exceed 255 characters.',

            // Order & Status
            'sort_order.integer' => 'The sort order must be a number.',
            'sort_order.min' => 'The sort order must be at least 0.',
            'is_active.boolean' => 'The active status must be true or false.',
            'is_featured.boolean' => 'The featured status must be true or false.',
            'show_on_homepage.boolean' => 'The homepage display status must be true or false.',
            'show_on_services_page.boolean' => 'The services page display status must be true or false.',

            // Metadata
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
            'short_description' => $this->input('short_description') ? trim($this->input('short_description')) : null,
            'description' => $this->input('description') ? trim($this->input('description')) : null,
            'icon' => $this->input('icon') ? trim($this->input('icon')) : null,
        ]);

        // 🔥 Auto-generate slug from name if not provided
        if (empty($this->input('slug')) && $this->has('name') && !empty($this->input('name'))) {
            $this->merge([
                'slug' => \Illuminate\Support\Str::slug($this->input('name')),
            ]);
        }

        // 🔥 Convert boolean fields
        $booleanFields = ['is_active', 'is_featured', 'show_on_homepage', 'show_on_services_page'];
        foreach ($booleanFields as $field) {
            if ($this->has($field)) {
                $value = $this->input($field);
                if (is_string($value)) {
                    $value = filter_var($value, FILTER_VALIDATE_BOOLEAN);
                }
                $this->merge([$field => (bool) $value]);
            }
        }

        // 🔥 Set default values if not provided
        if (!$this->has('is_active') || $this->input('is_active') === null) {
            $this->merge(['is_active' => true]);
        }
        if (!$this->has('is_featured') || $this->input('is_featured') === null) {
            $this->merge(['is_featured' => false]);
        }
        if (!$this->has('show_on_homepage') || $this->input('show_on_homepage') === null) {
            $this->merge(['show_on_homepage' => false]);
        }
        if (!$this->has('show_on_services_page') || $this->input('show_on_services_page') === null) {
            $this->merge(['show_on_services_page' => true]);
        }

        // 🔥 Handle features: decode JSON string to array if needed
        if ($this->has('features')) {
            $features = $this->input('features');
            if (is_string($features)) {
                $decoded = json_decode($features, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $this->merge(['features' => $decoded]);
                }
            }
        }

        // 🔥 Ensure meta_data is an array
        if (!$this->has('meta_data') || !is_array($this->input('meta_data'))) {
            $this->merge(['meta_data' => []]);
        }
    }

    //Get the error messages for the defined validation rules.
    public function attributes(): array
    {
        return [
            'name' => 'service name',
            'slug' => 'URL slug',
            'short_description' => 'short description',
            'description' => 'description',
            'icon' => 'icon',
            'image' => 'image',
            'banner_image' => 'banner image',
            'service_category_id' => 'category',
            'features' => 'features',
            'sort_order' => 'sort order',
            'is_active' => 'active status',
            'is_featured' => 'featured status',
            'show_on_homepage' => 'homepage display status',
            'show_on_services_page' => 'services page display status',
            'meta_data' => 'meta data',
        ];
    }

    //Stop validating on the first failure.
    protected function stopOnFirstFailure(): bool
    {
        return false;
    }
}