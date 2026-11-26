<?php

namespace App\Http\Requests\Section;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReorderSectionsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * 
     * 🔥 Authorization is handled by Policies in the Controller.
     * The Controller will call: $this->authorize('update', $page);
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
            'sections' => [
                'required',
                'array',
                'min:1',
            ],
            'sections.*.id' => [
                'required',
                'integer',
                'exists:sections,id',
            ],
            'sections.*.order' => [
                'required',
                'integer',
                'min:0',
                'max:9999',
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
            'sections.required' => 'Please provide the sections list.',
            'sections.array' => 'The sections must be a valid array.',
            'sections.min' => 'At least one section is required.',
            'sections.*.id.required' => 'Each section must have an ID.',
            'sections.*.id.integer' => 'The section ID must be a number.',
            'sections.*.id.exists' => 'One or more sections do not exist.',
            'sections.*.order.required' => 'Each section must have an order value.',
            'sections.*.order.integer' => 'The order must be a number.',
            'sections.*.order.min' => 'The order must be at least 0.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // 🔥 Ensure sections is an array
        if ($this->has('sections') && !is_array($this->input('sections'))) {
            $this->merge(['sections' => []]);
        }

        // 🔥 If sections is a string (JSON), decode it
        if ($this->has('sections') && is_string($this->input('sections'))) {
            try {
                $sections = json_decode($this->input('sections'), true);
                if (is_array($sections)) {
                    $this->merge(['sections' => $sections]);
                }
            } catch (\Exception $e) {
                // Keep as is, validation will catch it
            }
        }

        // 🔥 Ensure each section has valid data
        if ($this->has('sections') && is_array($this->input('sections'))) {
            $sections = $this->input('sections');
            
            // 🔥 Remove any sections without an ID or order
            $sections = array_filter($sections, function ($section) {
                return isset($section['id']) && isset($section['order']);
            });

            // 🔥 Sort sections by order (optional, but helps with validation)
            usort($sections, function ($a, $b) {
                return $a['order'] <=> $b['order'];
            });

            $this->merge(['sections' => $sections]);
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
            'sections' => 'sections list',
            'sections.*.id' => 'section ID',
            'sections.*.order' => 'section order',
        ];
    }

    /**
     * Stop validating on the first failure.
     */
    protected function stopOnFirstFailure(): bool
    {
        return false;
    }

    /**
     * Get the validated sections data.
     *
     * @return array
     */
    public function getSections(): array
    {
        return $this->validated()['sections'] ?? [];
    }

    /**
     * Get the section IDs as a list for database queries.
     *
     * @return array<int>
     */
    public function getSectionIds(): array
    {
        return array_column($this->getSections(), 'id');
    }

    /**
     * Check if the request has valid sections.
     *
     * @return bool
     */
    public function hasValidSections(): bool
    {
        $sections = $this->getSections();
        
        if (empty($sections)) {
            return false;
        }

        // 🔥 Check for duplicate IDs
        $ids = $this->getSectionIds();
        return count($ids) === count(array_unique($ids));
    }
}