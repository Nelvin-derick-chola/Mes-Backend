<?php

namespace App\Http\Requests\Testimonial;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTestimonialRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * 
     * 🔥 Authorization is handled by Policies in the Controller.
     * The Controller will call: $this->authorize('create', Testimonial::class);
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
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('testimonials', 'email'),
            ],
            'position' => [
                'nullable',
                'string',
                'max:255',
            ],
            'company' => [
                'nullable',
                'string',
                'max:255',
            ],
            'content' => [
                'required',
                'string',
                'min:10',
                'max:5000',
            ],
            'rating' => [
                'nullable',
                'integer',
                'min:1',
                'max:5',
            ],
            'avatar' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:2048',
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
            'is_featured' => [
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
            'name.required' => 'The testimonial name is required.',
            'name.min' => 'The name must be at least 2 characters.',
            'email.unique' => 'This email address already has a testimonial.',
            'content.required' => 'The testimonial content is required.',
            'content.min' => 'The content must be at least 10 characters.',
            'content.max' => 'The content must not exceed 5000 characters.',
            'rating.integer' => 'The rating must be a whole number.',
            'rating.min' => 'The rating must be at least 1 star.',
            'rating.max' => 'The rating cannot exceed 5 stars.',
            'avatar.image' => 'The file must be an image.',
            'avatar.mimes' => 'The image must be a JPEG, PNG, JPG, or WEBP file.',
            'avatar.max' => 'The avatar must not exceed 2MB.',
            'sort_order.integer' => 'The sort order must be a number.',
            'sort_order.min' => 'The sort order must be at least 0.',
            'is_active.boolean' => 'The active status must be true or false.',
            'is_featured.boolean' => 'The featured status must be true or false.',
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
            'email' => $this->input('email') ? trim($this->input('email')) : null,
            'position' => $this->input('position') ? trim($this->input('position')) : null,
            'company' => $this->input('company') ? trim($this->input('company')) : null,
            'content' => $this->input('content') ? trim($this->input('content')) : null,
        ]);

        // 🔥 Convert boolean fields
        $booleanFields = ['is_active', 'is_featured'];
        foreach ($booleanFields as $field) {
            if ($this->has($field)) {
                $this->merge([
                    $field => filter_var($this->input($field), FILTER_VALIDATE_BOOLEAN),
                ]);
            }
        }

        // 🔥 Set default values if not provided
        if (!$this->has('is_active')) {
            $this->merge(['is_active' => true]);
        }

        if (!$this->has('is_featured')) {
            $this->merge(['is_featured' => false]);
        }

        if (!$this->has('rating')) {
            $this->merge(['rating' => 5]);
        }

        // 🔥 If email is provided, it should be trimmed and lowercased
        if ($this->has('email') && $this->input('email')) {
            $this->merge([
                'email' => strtolower(trim($this->input('email'))),
            ]);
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
            'name' => 'name',
            'email' => 'email address',
            'position' => 'position',
            'company' => 'company',
            'content' => 'testimonial content',
            'rating' => 'rating',
            'avatar' => 'avatar image',
            'sort_order' => 'sort order',
            'is_active' => 'active status',
            'is_featured' => 'featured status',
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