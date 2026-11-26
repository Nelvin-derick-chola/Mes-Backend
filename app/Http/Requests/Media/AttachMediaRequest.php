<?php

namespace App\Http\Requests\Media;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AttachMediaRequest extends FormRequest
{
    //Same whitelist as StoreMediaRequest.
    public const ALLOWED_MODELS = [
        'Page',
        'Section',
        'SectionItem',
        'Service',
        'ServiceCategory',
        'TeamMember',
        'TeamCategory',
        'Testimonial',
        'PageTemplate',
        'Setting',
    ];

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'media_id' => [
                'required',
                'integer',
                'exists:media,id',
            ],
            'model_type' => [
                'required',
                'string',
                Rule::in(self::ALLOWED_MODELS),
            ],
            'model_id' => [
                'required',
                'integer',
                'min:1',
            ],
            'collection' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9_-]+$/i',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'media_id.required' => 'Please specify a media item to attach.',
            'media_id.exists' => 'The selected media item does not exist.',

            'model_type.required' => 'Please specify the target model type.',
            'model_type.in' => 'The specified model type is not supported.',

            'model_id.required' => 'Please specify the target model ID.',
            'model_id.integer' => 'The model ID must be a number.',

            'collection.regex' => 'The collection name may only contain letters, numbers, hyphens, and underscores.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Default collection name
        if (!$this->has('collection') || empty($this->input('collection'))) {
            $this->merge(['collection' => 'default']);
        } else {
            $this->merge([
                'collection' => strtolower(trim($this->input('collection'))),
            ]);
        }
    }

    public function attributes(): array
    {
        return [
            'media_id' => 'media',
            'model_type' => 'model type',
            'model_id' => 'model ID',
            'collection' => 'collection',
        ];
    }

    protected function stopOnFirstFailure(): bool
    {
        return false;
    }
}