<?php

namespace App\Http\Requests\Media;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    
    //Whitelist of allowed model types for polymorphic relationships.
    //Prevents SQL injection and dynamic class loading attacks.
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
            'file' => [
                'required',
                'file',
                'max:10240', // 10MB
                'mimes:jpeg,png,jpg,gif,webp,svg,pdf,doc,docx,xls,xlsx,mp4,mp3,zip',
            ],
            'collection' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9_-]+$/i',
            ],
            'model_type' => [
                'nullable',
                'string',
                Rule::in(self::ALLOWED_MODELS),
            ],
            'model_id' => [
                'nullable',
                'integer',
                'min:1',
                // 🔥 Only validate if model_type is present
                'required_with:model_type',
            ],
            'custom_properties' => [
                'nullable',
                'array',
            ],
            'custom_properties.alt_text' => [
                'nullable',
                'string',
                'max:255',
            ],
            'custom_properties.title' => [
                'nullable',
                'string',
                'max:255',
            ],
            'custom_properties.caption' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'custom_properties.folder' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9_\/-]+$/i',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'Please select a file to upload.',
            'file.file' => 'The upload must be a valid file.',
            'file.max' => 'The file must not exceed 10MB.',
            'file.mimes' => 'This file type is not allowed.',

            'collection.regex' => 'The collection name may only contain letters, numbers, hyphens, and underscores.',

            'model_type.in' => 'The specified model type is not supported.',
            'model_id.required_with' => 'A model ID is required when specifying a model type.',
            'model_id.integer' => 'The model ID must be a number.',

            'custom_properties.alt_text.max' => 'The alt text must not exceed 255 characters.',
            'custom_properties.title.max' => 'The title must not exceed 255 characters.',
            'custom_properties.caption.max' => 'The caption must not exceed 1000 characters.',
            'custom_properties.folder.regex' => 'The folder path contains invalid characters.',
        ];
    }

    protected function prepareForValidation(): void
    {
        //Trim collection
        if ($this->has('collection') && $this->input('collection')) {
            $this->merge([
                'collection' => strtolower(trim($this->input('collection'))),
            ]);
        }

        //Default collection name
        if (!$this->has('collection') || empty($this->input('collection'))) {
            $this->merge(['collection' => 'default']);
        }

        //Ensure custom_properties is an array
        if ($this->has('custom_properties') && !is_array($this->input('custom_properties'))) {
            $this->merge(['custom_properties' => []]);
        }
    }

    public function attributes(): array
    {
        return [
            'file' => 'file',
            'collection' => 'collection',
            'model_type' => 'model type',
            'model_id' => 'model ID',
            'custom_properties' => 'custom properties',
        ];
    }

    protected function stopOnFirstFailure(): bool
    {
        return false;
    }
}