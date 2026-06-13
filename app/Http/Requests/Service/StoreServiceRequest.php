<?php
namespace App\Http\Requests\Service;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('services', 'slug')],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['required', 'string'],
            'icon' => ['nullable', 'string', 'max:50'],
            'image' => ['nullable', 'image', 'max:5120', 'mimes:jpeg,png,jpg,webp'],
            'banner_image' => ['nullable', 'image', 'max:5120', 'mimes:jpeg,png,jpg,webp'],
            'service_category_uuid' => ['required', 'exists:service_categories,uuid'],
            'features' => ['nullable', 'array'],
            'features.*' => ['string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'show_on_homepage' => ['nullable', 'boolean'],
            'show_on_services_page' => ['nullable', 'boolean'],
            'meta_data' => ['nullable', 'array'],
        ];
    }
    
    public function messages(): array
    {
        return [
            'name.required' => 'Service name is required',
            'description.required' => 'Service description is required',
            'service_category_uuid.required' => 'Please select a category',
            'service_category_uuid.exists' => 'Selected category does not exist',
            'image.image' => 'File must be an image',
            'image.max' => 'Image must not exceed 5MB',
            'features.*.max' => 'Each feature must not exceed 255 characters',
        ];
    }
    
    protected function prepareForValidation(): void
    {
        $booleanFields = ['is_active', 'is_featured', 'show_on_homepage', 'show_on_services_page'];
        foreach ($booleanFields as $field) {
            if ($this->has($field)) {
                $this->merge([$field => filter_var($this->$field, FILTER_VALIDATE_BOOLEAN)]);
            }
        }
    }
}