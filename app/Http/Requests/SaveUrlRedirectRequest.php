<?php

namespace App\Http\Requests;

use App\Models\UrlRedirect;
use App\Services\UrlRedirectResolver;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SaveUrlRedirectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $resolver = app(UrlRedirectResolver::class);
        $source = $this->input('source_path');
        if (is_string($source)) {
            $source = trim($source);
            if ($resolver->validUrl($source) && ! str_contains($source, '?') && ! str_contains($source, '#')) {
                $source = $resolver->localPath($source) ?? $source;
            }
            $this->merge(['source_path' => $source]);
        }
        if (is_string($this->input('destination'))) {
            $this->merge(['destination' => trim($this->input('destination'))]);
        }
    }

    public function rules(): array
    {
        return [
            'source_path' => ['required', 'string', 'max:700', Rule::unique('url_redirects')->ignore($this->route('urlRedirect'))],
            'destination' => ['required', 'string', 'max:2048'],
            'status_code' => ['required', 'integer', Rule::in([301, 302])],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }
            $resolver = app(UrlRedirectResolver::class);
            $source = $this->string('source_path')->toString();
            $destination = $this->string('destination')->toString();
            if (! $resolver->validUrl($source) || ! str_starts_with($source, '/') || str_contains($source, '?') || str_contains($source, '#') || $resolver->reserved($source)) {
                $validator->errors()->add('source_path', 'Use a public website path or this website’s full URL, without a query string or fragment. CMS and asset paths are excluded.');
            }
            if (! $resolver->validUrl($destination)) {
                $validator->errors()->add('destination', 'Use a path starting with / or a complete http:// or https:// URL.');

                return;
            }
            $next = $resolver->localPath($destination);
            $links = UrlRedirect::query()->when($this->route('urlRedirect'), fn ($query, $redirect) => $query->whereKeyNot($redirect->id))->pluck('destination', 'source_path')->all();
            $seen = [$source => true];
            while ($next !== null) {
                if (isset($seen[$next])) {
                    $validator->errors()->add('destination', 'This destination creates a redirect loop. Choose the final page URL.');
                    break;
                }
                $seen[$next] = true;
                $next = isset($links[$next]) ? $resolver->localPath($links[$next]) : null;
            }
        }];
    }
}
