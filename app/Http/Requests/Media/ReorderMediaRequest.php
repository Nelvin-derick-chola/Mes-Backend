<?php

namespace App\Http\Requests\Media;

use Illuminate\Foundation\Http\FormRequest;

class ReorderMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items' => [
                'required',
                'array',
                'min:1',
            ],
            'items.*.id' => [
                'required',
                'integer',
                'exists:media,id',
            ],
            'items.*.order' => [
                'required',
                'integer',
                'min:0',
                'max:9999',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Please provide the items list.',
            'items.array' => 'The items must be a valid array.',
            'items.min' => 'At least one item is required.',

            'items.*.id.required' => 'Each item must have an ID.',
            'items.*.id.integer' => 'Each item ID must be a number.',
            'items.*.id.exists' => 'One or more media items do not exist.',

            'items.*.order.required' => 'Each item must have an order value.',
            'items.*.order.integer' => 'The order must be a number.',
            'items.*.order.min' => 'The order must be at least 0.',
            'items.*.order.max' => 'The order must not exceed 9999.',
        ];
    }

    public function attributes(): array
    {
        return [
            'items' => 'items',
            'items.*.id' => 'media ID',
            'items.*.order' => 'order',
        ];
    }

    protected function stopOnFirstFailure(): bool
    {
        return false;
    }
}