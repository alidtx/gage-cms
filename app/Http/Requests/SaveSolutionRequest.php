<?php

namespace App\Http\Requests;

use App\Rules\StaticSvg;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SaveSolutionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if (! $this->filled('slug')) {
            $this->merge(['slug' => $this->route('solution')?->slug ?? Str::slug((string) $this->input('title'))]);
        }
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('solutions')->ignore($this->route('solution'))],
            'short_description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'is_active' => ['required', 'boolean'],
            'image' => ['bail', 'nullable', 'file', 'max:64', 'extensions:svg', new StaticSvg],
            'remove_image' => ['sometimes', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['image' => 'SVG icon'];
    }
}
