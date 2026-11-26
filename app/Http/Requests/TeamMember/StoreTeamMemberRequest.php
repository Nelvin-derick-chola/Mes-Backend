<?php

namespace App\Http\Requests\TeamMember;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTeamMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => [
                'required',
                'integer',
                'exists:team_categories,id',
            ],
            'name' => [
                'required',
                'string',
                'max:255',
                'min:2',
            ],
            'position' => [
                'required',
                'string',
                'max:255',
                'min:2',
            ],
            'bio' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'email' => [
                'bail',
                'nullable',
                'email',
                'max:255',
                Rule::unique('team_members', 'email')->whereNull('deleted_at'),
            ],
            'phone' => [
                'nullable',
                'string',
                'max:50',
                'regex:/^[\+\d\s\-\(\)]+$/',
            ],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:2048', // 2MB
            ],
            'facebook' => [
                'nullable',
                'url',
                'max:255',
                'regex:/^(https?:\/\/)?(www\.)?facebook\.com\/.+/',
            ],
            'twitter' => [
                'nullable',
                'url',
                'max:255',
                'regex:/^(https?:\/\/)?(www\.)?(twitter\.com|x\.com)\/.+/',
            ],
            'linkedin' => [
                'nullable',
                'url',
                'max:255',
                'regex:/^(https?:\/\/)?(www\.)?linkedin\.com\/in\/.+/',
            ],
            'instagram' => [
                'nullable',
                'url',
                'max:255',
                'regex:/^(https?:\/\/)?(www\.)?instagram\.com\/.+/',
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
            'is_featured' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'The selected category does not exist.',
            'name.required' => 'The team member name is required.',
            'name.min' => 'The name must be at least 2 characters.',
            'position.required' => 'The position is required.',
            'email.unique' => 'This email is already assigned to another team member.',
            'phone.regex' => 'Please enter a valid phone number.',
            'photo.max' => 'The photo must not be larger than 2MB.',
            'photo.mimes' => 'The photo must be a JPEG, PNG, JPG, GIF, or WEBP file.',
            'facebook.regex' => 'Please enter a valid Facebook profile URL.',
            'twitter.regex' => 'Please enter a valid Twitter/X profile URL.',
            'linkedin.regex' => 'Please enter a valid LinkedIn profile URL.',
            'instagram.regex' => 'Please enter a valid Instagram profile URL.',
            'order.integer' => 'The order must be a number.',
            'order.min' => 'The order must be at least 0.',
            'is_active.boolean' => 'The active status must be true or false.',
            'is_featured.boolean' => 'The featured status must be true or false.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        //Trim all string inputs
        $this->merge([
            'name' => $this->input('name') ? trim($this->input('name')) : null,
            'position' => $this->input('position') ? trim($this->input('position')) : null,
            'bio' => $this->input('bio') ? trim($this->input('bio')) : null,
            'email' => $this->input('email') ? strtolower(trim($this->input('email'))) : null,
            'phone' => $this->input('phone') ? trim($this->input('phone')) : null,
            'facebook' => $this->input('facebook') ? trim($this->input('facebook')) : null,
            'twitter' => $this->input('twitter') ? trim($this->input('twitter')) : null,
            'linkedin' => $this->input('linkedin') ? trim($this->input('linkedin')) : null,
            'instagram' => $this->input('instagram') ? trim($this->input('instagram')) : null,
        ]);

        //Convert boolean fields
        $booleanFields = ['is_active', 'is_featured'];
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
        if (!$this->has('is_featured') || $this->input('is_featured') === null) {
            $this->merge(['is_featured' => false]);
        }
    }

    public function attributes(): array
    {
        return [
            'category_id' => 'category',
            'name' => 'name',
            'position' => 'position',
            'bio' => 'biography',
            'email' => 'email address',
            'phone' => 'phone number',
            'photo' => 'photo',
            'facebook' => 'Facebook URL',
            'twitter' => 'Twitter/X URL',
            'linkedin' => 'LinkedIn URL',
            'instagram' => 'Instagram URL',
            'order' => 'display order',
            'is_active' => 'active status',
            'is_featured' => 'featured status',
        ];
    }

    protected function stopOnFirstFailure(): bool
    {
        return false;
    }
}