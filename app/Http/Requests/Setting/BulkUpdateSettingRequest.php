<?php

namespace App\Http\Requests\Setting;

use Illuminate\Foundation\Http\FormRequest;

class BulkUpdateSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'settings' => [
                'required',
                'array',
                'min:1',
            ],
            'settings.*.key' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9_\-\.]+$/i', // Alphanumeric, dash, underscore, dot
            ],
            //Accept any value type
            'settings.*.value' => [
                'present',
            ],
            'settings.*.group' => [
                'nullable',
                'string',
                'max:100',
                'regex:/^[a-z0-9_-]+$/i',
            ],
            'settings.*.type' => [
                'nullable',
                'string',
                'in:string,boolean,integer,float,json,array',
            ],
            'settings.*.is_public' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'settings.required' => 'The settings array is required.',
            'settings.array' => 'The settings must be a valid array.',
            'settings.min' => 'At least one setting is required.',

            'settings.*.key.required' => 'Each setting must have a key.',
            'settings.*.key.string' => 'The setting key must be a text string.',
            'settings.*.key.max' => 'The setting key must not exceed 255 characters.',
            'settings.*.key.regex' => 'The setting key may only contain letters, numbers, hyphens, underscores, and dots.',

            'settings.*.value.present' => 'Each setting must have a value (use null to clear it).',

            'settings.*.group.string' => 'The group must be a text string.',
            'settings.*.group.max' => 'The group must not exceed 100 characters.',
            'settings.*.group.regex' => 'The group may only contain letters, numbers, hyphens, and underscores.',

            'settings.*.type.in' => 'The type must be one of: string, boolean, integer, float, json, array.',
            'settings.*.is_public.boolean' => 'The public status must be true or false.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('settings') && is_array($this->input('settings'))) {
            $settings = $this->input('settings');

            foreach ($settings as $index => $setting) {
                if (!is_array($setting)) {
                    continue;
                }

                //Trim key and group
                if (isset($setting['key']) && is_string($setting['key'])) {
                    $settings[$index]['key'] = trim($setting['key']);
                }
                if (isset($setting['group']) && is_string($setting['group'])) {
                    $settings[$index]['group'] = trim($setting['group']);
                }

                //Convert is_public string to boolean
                if (isset($setting['is_public'])) {
                    $value = $setting['is_public'];
                    if (is_string($value)) {
                        $value = filter_var($value, FILTER_VALIDATE_BOOLEAN);
                    }
                    $settings[$index]['is_public'] = (bool) $value;
                }
            }

            $this->merge(['settings' => $settings]);
        }
    }

    public function attributes(): array
    {
        return [
            'settings' => 'settings',
            'settings.*.key' => 'setting key',
            'settings.*.value' => 'setting value',
            'settings.*.group' => 'setting group',
            'settings.*.type' => 'setting type',
            'settings.*.is_public' => 'setting public status',
        ];
    }

    protected function stopOnFirstFailure(): bool
    {
        return false;
    }
}