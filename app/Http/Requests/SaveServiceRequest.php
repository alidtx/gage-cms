<?php

namespace App\Http\Requests;

use App\Rules\StaticSvg;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $icon = $this->input('icon');
        if (is_string($icon) && preg_match('/^\s*<i\s+class=(["\'])([a-z0-9 -]+)\1\s*>\s*<\/i>\s*$/i', $icon, $matches)) {
            $this->merge(['icon' => trim($matches[2])]);
        }
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'icon' => $this->hasFile('icon') ? ['nullable', 'file', 'max:64', new StaticSvg] : ['nullable', 'string', 'max:255', 'regex:/^(?:fa-solid|fa-regular|fa-brands|fas|far|fab|fa)\s+fa-[a-z0-9-]+(?:\s+fa-[a-z0-9-]+)*$/'],
            'link' => ['nullable', 'string', 'max:2048', 'regex:~^(?:/(?!/)[^\\s\\\\]*|https?://[^\\s\\\\]+)$~i'],
            'description' => ['nullable', 'string', 'max:160'],
            'entity_id' => ['required', 'integer', Rule::exists('entities', 'id')->whereNull('deleted_at')],
        ];
    }
}
