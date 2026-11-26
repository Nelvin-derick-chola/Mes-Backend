<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->user()?->id;

        return [
            'first_name' => [
                'sometimes',
                'required',
                'string',
                'max:50',
            ],
            'last_name' => [
                'sometimes',
                'required',
                'string',
                'max:50',
            ],
            'email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'current_password' => [
                'required_with:password',
                'string',
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'email.required' => 'Email is required.',
            'email.unique' => 'This email is already in use.',
            'current_password.required_with' => 'Please provide your current password.',
            'password.min' => 'The new password must be at least 8 characters.',
            'password.confirmed' => 'The password confirmation does not match.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'first_name' => $this->input('first_name') ? trim($this->input('first_name')) : null,
            'last_name' => $this->input('last_name') ? trim($this->input('last_name')) : null,
            'email' => $this->input('email') ? strtolower(trim($this->input('email'))) : null,
        ]);
    }

    public function attributes(): array
    {
        return [
            'first_name' => 'first name',
            'last_name' => 'last name',
            'email' => 'email address',
            'current_password' => 'current password',
            'password' => 'new password',
        ];
    }
}