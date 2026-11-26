<?php

namespace App\Http\Requests\SectionItem;

use Illuminate\Foundation\Http\FormRequest;

class ReorderSectionItemsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items' => ['required', 'array'],
            'items.*.id' => ['required', 'integer', 'exists:section_items,id'],
            'items.*.order' => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Please provide the items list.',
            'items.array' => 'The items must be a valid array.',
            'items.*.id.required' => 'Each item must have an ID.',
            'items.*.id.exists' => 'One or more items do not exist.',
            'items.*.order.required' => 'Each item must have an order value.',
            'items.*.order.min' => 'The order must be at least 0.',
        ];
    }
}