<?php

namespace App\Http\Requests\Service;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $service = $this->route('service');

        return [
            'name' => ['sometimes', 'required', 'string', 'max:100'],
            'slug' => [
                'sometimes',
                'nullable',
                'string',
                'max:120',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('services', 'slug')
                    ->ignore($service->id)
                    ->whereNull('deleted_at'),
            ],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['sometimes', 'required', 'string', 'max:10000'],
            'icon' => ['nullable', 'string', 'max:50'],
            'image' => ['nullable', 'image', 'max:5120', 'mimes:jpeg,png,jpg,webp'],
            'banner_image' => ['nullable', 'image', 'max:5120', 'mimes:jpeg,png,jpg,webp'],
            // ✅ CHANGE THIS
            'service_category_uuid' => [
                'sometimes',
                'required',
                'exists:service_categories,uuid',
            ],
            'features' => ['nullable', 'string'],
            'features.*' => ['string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'show_on_homepage' => ['nullable', 'boolean'],
            'show_on_services_page' => ['nullable', 'boolean'],
            'meta_title' => ['nullable', 'string', 'max:100'],
            'meta_description' => ['nullable', 'string', 'max:255'],
            'meta_keywords' => ['nullable', 'array'],
            'meta_keywords.*' => ['string', 'max:50'],
            'metadata' => ['nullable', 'array'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The service name is required.',
            'description.required' => 'The service description is required.',
            'service_category_uuid.required' => 'Please select a service category.',
            'service_category_uuid.exists' => 'The selected category does not exist.',
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'The image must be a JPEG, PNG, JPG, or WebP.',
            'image.max' => 'The image must not exceed 5MB.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $booleanFields = ['is_active', 'is_featured', 'show_on_homepage', 'show_on_services_page'];
        
        foreach ($booleanFields as $field) {
            if ($this->has($field)) {
                $this->merge([
                    $field => filter_var($this->$field, FILTER_VALIDATE_BOOLEAN),
                ]);
            }
        }
    }
}