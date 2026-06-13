<?php

namespace App\Http\Requests\TeamCategory;

use Illuminate\Foundation\Http\FormRequest;

class StoreTeamCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:team_categories,name',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'show_on_homepage' => 'nullable|boolean',
        ];
    }
}