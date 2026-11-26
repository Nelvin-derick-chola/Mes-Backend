<?php

namespace App\Http\Requests\Page;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePageRequest extends FormRequest
{

     // Determine if the user is authorized to make this request. 
     //Authorization is handled by Policies in the Controller.
     //The Controller will call: $this->authorize('create', Page::class);
    public function authorize(): bool
    {
        return true;
    }

     //Get the validation rules that apply to the request.
     // \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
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
                Rule::unique('pages', 'slug'),
            ],
            'template_id' => [
                'nullable',
                'exists:page_templates,id',
            ],
            'title' => [
                'nullable',
                'string',
                'max:255',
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
            'name.required' => 'The page name is required.',
            'name.min' => 'The page name must be at least 2 characters.',
            'slug.unique' => 'This slug is already in use. Please choose another.',
            'slug.regex' => 'The slug may only contain lowercase letters, numbers, and hyphens.',
            'template_id.exists' => 'The selected template does not exist.',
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
        // 🔥 Trim all string inputs
        $this->merge([
            'name' => $this->input('name') ? trim($this->input('name')) : null,
            'slug' => $this->input('slug') ? trim(strtolower($this->input('slug'))) : null,
            'title' => $this->input('title') ? trim($this->input('title')) : null,
            'meta_description' => $this->input('meta_description') ? trim($this->input('meta_description')) : null,
            'meta_keywords' => $this->input('meta_keywords') ? trim($this->input('meta_keywords')) : null,
        ]);

        // 🔥 Auto-generate slug from name if not provided
        if (!$this->has('slug') || empty($this->input('slug'))) {
            $this->merge([
                'slug' => \Illuminate\Support\Str::slug($this->input('name')),
            ]);
        }

        // 🔥 Set default values
        if (!$this->has('is_published')) {
            $this->merge(['is_published' => false]);
        }

        if (!$this->has('published_at')) {
            $this->merge(['published_at' => null]);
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