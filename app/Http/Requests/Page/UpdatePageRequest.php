<?php

namespace App\Http\Requests\Page;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePageRequest extends FormRequest
{
    //Determine if the user is authorized to make this request.
    //Authorization is handled by Policies in the Controller.
    //The Controller will call: $this->authorize('update', $page);
    public function authorize(): bool
    {
        return true;
    }

    
    //Get the validation rules that apply to the request.
    //@return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
    public function rules(): array
    {
        $page = $this->route('page');

        return [
            'name' => [
                'sometimes',
                'string',
                'max:255',
                'min:2',
            ],
            'slug' => [
                'sometimes',
                'string',
                'max:255',
                'min:2',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('pages', 'slug')->ignore($page?->id),
            ],
            'template_id' => [
                'sometimes',
                'exists:page_templates,id',
            ],
            'title' => [
                'sometimes',
                'string',
                'max:255',
                'nullable'
            ],
            'meta_description' => [
                'nullable',
                'string',
                'max:500',
            ],
            'meta_keywords' => [
                'nullable',
                'string',
                'max:255',
            ],
            'og_image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:2048',
            ],
            'settings' => [
                'nullable',
                'array',
            ],
            'is_published' => [
                'nullable',
                'boolean',
            ],
            'published_at' => [
                'nullable',
                'date',
                'date_format:Y-m-d H:i:s',
            ],
        ];
    }

    //Get custom messages for validator errors.
    public function messages(): array
    {
        return [
            'name.min' => 'The page name must be at least 2 characters.',
            'name.max' => 'The page name cannot exceed 255 characters.',
            'slug.unique' => 'This slug is already in use. Please choose another.',
            'slug.regex' => 'The slug may only contain lowercase letters, numbers, and hyphens.',
            'template_id.exists' => 'The selected template does not exist.',
            'title.max' => 'The title cannot exceed 255 characters.',
            'meta_description.max' => 'The meta description cannot exceed 500 characters.',
            'meta_keywords.max' => 'The meta keywords cannot exceed 255 characters.',
            'og_image.image' => 'The file must be an image.',
            'og_image.mimes' => 'The image must be a JPEG, PNG, JPG, GIF, or WEBP file.',
            'og_image.max' => 'The image must not be larger than 2MB.',
            'is_published.boolean' => 'The published status must be true or false.',
            'published_at.date' => 'Please provide a valid publication date.',
            'published_at.date_format' => 'The publication date must be in YYYY-MM-DD HH:MM:SS format.',
        ];
    }

    //Prepare the data for validation.
protected function prepareForValidation(): void
{
    $stringFields = ['name', 'slug', 'title', 'meta_description', 'meta_keywords'];
    $trimmed = [];

    foreach ($stringFields as $field) {
        if ($this->has($field)) {                 // ← has(), NOT exists()
            $value = $this->input($field);
            $trimmed[$field] = is_string($value) ? trim($value) : $value;
        }
    }

    if (isset($trimmed['slug']) && is_string($trimmed['slug'])) {
        $trimmed['slug'] = strtolower($trimmed['slug']);
    }

    if (!empty($trimmed)) {
        $this->merge($trimmed);
    }

    // Auto-slug for the create form (only fires when name is sent)
    if (!$this->has('slug') && !empty($this->input('name'))) {
        $this->merge([
            'slug' => \Illuminate\Support\Str::slug($this->input('name')),
        ]);
    }
}



    //Get the error messages for the defined validation rules.
    public function attributes(): array
    {
        return [
            'name' => 'page name',
            'slug' => 'URL slug',
            'template_id' => 'template',
            'title' => 'page title',
            'meta_description' => 'meta description',
            'meta_keywords' => 'meta keywords',
            'og_image' => 'OG image',
            'settings' => 'settings',
            'is_published' => 'published status',
            'published_at' => 'publication date',
        ];
    }

    //Stop validating on the first failure.
    protected function stopOnFirstFailure(): bool
    {
        return false;
    }
}