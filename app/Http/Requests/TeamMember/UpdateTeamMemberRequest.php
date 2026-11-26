<?php

namespace App\Http\Requests\TeamMember;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTeamMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    //Get the validation rules that apply to the request.
    public function rules(): array
    {
        // 🔥 Get the TeamMember model from route (ID-based binding)
        $member = $this->route('team_member');
        $id = $member?->id;

        return [
            // 🔥 Changed from UUID to ID
            'category_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:team_categories,id',
            ],
            'name' => [
                'sometimes',
                'string',
                'max:255',
                'min:2',
            ],
            'position' => [
                'sometimes',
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
                Rule::unique('team_members', 'email')
                    ->ignore($id)
                    ->whereNull('deleted_at'),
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
                'max:2048',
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

    //Get custom messages for validator errors.
    public function messages(): array
    {
        return [
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'The selected category does not exist.',
            'name.min' => 'The name must be at least 2 characters.',
            'name.max' => 'The name must not exceed 255 characters.',
            'position.min' => 'The position must be at least 2 characters.',
            'position.max' => 'The position must not exceed 255 characters.',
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

    //Prepare the data for validation.
    protected function prepareForValidation(): void
    {
        // 🔥 Trim string inputs (only if present)
        $fields = ['name', 'position', 'bio', 'email', 'phone', 'facebook', 'twitter', 'linkedin', 'instagram'];

        $merged = [];
        foreach ($fields as $field) {
            if ($this->has($field)) {
                $value = $this->input($field);
                if ($field === 'email') {
                    $merged[$field] = $value ? strtolower(trim($value)) : null;
                } else {
                    $merged[$field] = $value ? trim($value) : null;
                }
            }
        }
        if (!empty($merged)) {
            $this->merge($merged);
        }

        // 🔥 Convert boolean fields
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
    }

    //Get the error messages for the defined validation rules.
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

    //Stop validating on the first failure.
    protected function stopOnFirstFailure(): bool
    {
        return false;
    }
}