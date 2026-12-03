<?php

namespace App\Http\Requests;

use App\Rules\StaticSvg;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SaveServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if (! $this->filled('slug')) {
            $this->merge(['slug' => $this->route('service')?->slug ?: Str::slug((string) $this->input('title'))]);
        }
        $icon = $this->input('icon');
        if (is_string($icon) && preg_match('/^\s*<i\s+class=(["\'])([a-z0-9 -]+)\1\s*>\s*<\/i>\s*$/i', $icon, $matches)) {
            $this->merge(['icon' => trim($matches[2])]);
        }
    }

    public function rules(): array
    {
        return [
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('services')->where('entity_id', $this->input('entity_id'))->ignore($this->route('service'))],
            'page_content_id' => ['nullable', 'integer', Rule::exists('page_contents', 'id')->whereNull('deleted_at'), Rule::unique('services', 'page_content_id')->ignore($this->route('service'))],
            'is_active' => ['sometimes', 'boolean'],
            'title' => ['required', 'string', 'max:255'],
            'icon' => $this->hasFile('icon') ? ['nullable', 'file', 'max:64', new StaticSvg] : ['nullable', 'string', 'max:255', 'regex:/^(?:fa-solid|fa-regular|fa-brands|fas|far|fab|fa)\s+fa-[a-z0-9-]+(?:\s+fa-[a-z0-9-]+)*$/'],
            'link' => ['nullable', 'string', 'max:2048', 'regex:~^(?:/(?!/)[^\\s\\\\]*|https?://[^\\s\\\\]+)$~i'],
            'description' => ['nullable', 'string', 'max:160'],
            'entity_id' => ['required', 'integer', Rule::exists('entities', 'id')->whereNull('deleted_at')],
        ];
    }
}
