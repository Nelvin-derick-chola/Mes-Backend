<?php

namespace App\Http\Requests\Contact;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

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
                'required',
                'email',
                'max:255',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:50',
                'regex:/^[\+\d\s\-\(\)]+$/',
            ],
            'subject' => [
                'required',
                'string',
                'max:255',
                'min:3',
            ],
            'message' => [
                'required',
                'string',
                'min:10',
                'max:5000',
            ],
            // 🔥 Simple honeypot field to catch bots
            'website' => [
                'nullable',
                'string',
                'max:0', // Must be empty
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please provide your name.',
            'name.min' => 'The name must be at least 2 characters.',
            'email.required' => 'Please provide your email address.',
            'email.email' => 'Please provide a valid email address.',
            'phone.regex' => 'Please enter a valid phone number.',
            'subject.required' => 'Please provide a subject.',
            'subject.min' => 'The subject must be at least 3 characters.',
            'message.required' => 'Please provide a message.',
            'message.min' => 'The message must be at least 10 characters.',
            'message.max' => 'The message must not exceed 5000 characters.',
            'website.max' => 'Spam detected.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => $this->input('name') ? trim($this->input('name')) : null,
            'email' => $this->input('email') ? strtolower(trim($this->input('email'))) : null,
            'phone' => $this->input('phone') ? trim($this->input('phone')) : null,
            'subject' => $this->input('subject') ? trim($this->input('subject')) : null,
            'message' => $this->input('message') ? trim($this->input('message')) : null,
        ]);
    }
    public function attributes(): array
    {
        return [
            'name' => 'name',
            'email' => 'email address',
            'phone' => 'phone number',
            'subject' => 'subject',
            'message' => 'message',
        ];
    }
}