<?php

namespace App\Http\Requests\Testimonial;

use Illuminate\Foundation\Http\FormRequest;

class VerifyTestimonialRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * 
     * 🔥 This is a public endpoint – anyone with a valid token can verify.
     * Authorization is handled by the Controller/Service logic.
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
            'token' => [
                'required',
                'string',
                'min:32',
                'max:100',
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
            'token.required' => 'A verification token is required.',
            'token.string' => 'The verification token must be a valid string.',
            'token.min' => 'The verification token appears to be invalid.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // 🔥 Trim the token
        if ($this->has('token')) {
            $this->merge([
                'token' => trim($this->input('token')),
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
            'token' => 'verification token',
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