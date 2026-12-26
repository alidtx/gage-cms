<?php

namespace App\Http\Requests;

use App\Models\PageContent;
use App\Rules\StaticSvg;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SavePageContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if (! $this->filled('slug')) {
            $name = $this->input('name');
            $this->merge(['slug' => is_string($name) ? Str::slug($name, '_') : '']);
        }
        foreach (['content', 'meta'] as $field) {
            if (is_string($this->input($field))) {
                $decoded = json_decode($this->input($field), true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $this->merge([$field => $decoded]);
                }
            }
        }
    }

    public function rules(): array
    {
        $page = $this->route('pageContent');
        $isHome = $this->input('slug') === 'home';
        $existingSlides = $page instanceof PageContent ? data_get($page->content, 'hero.slides', []) : [];
        $allowedUrls = array_column($existingSlides, 'url');
        if ($page instanceof PageContent) {
            $allowedUrls[] = $isHome ? data_get($page->content, 'hero.video_url') : route('frontend.page-hero-image', $page);
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:[-_][a-z0-9]+)*$/', Rule::unique('page_contents', 'page')->ignore($this->route('pageContent'))],
            'is_active' => ['sometimes', 'boolean'],
            'is_featured' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:2147483647'],
            'remove_image' => ['sometimes', 'boolean'],
            'content.hero.image_hidden' => ['sometimes', 'boolean'],
            'image' => [Rule::prohibitedIf($isHome), 'nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'partner_logos' => ['sometimes', 'array', 'max:100'],
            'partner_logos.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'section_icons' => ['sometimes', 'array', 'max:100'],
            'section_icons.*' => ['array', 'max:100'],
            'section_icons.*.*' => ['nullable', 'file', 'max:64', new StaticSvg],
            'content.sections.*.items.*.icon' => ['nullable', 'string', 'max:2048'],
            'section_images' => ['sometimes', 'array', 'max:100'],
            'section_images.*' => ['array:image,items'],
            'section_images.*.image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'section_images.*.items' => ['sometimes', 'array', 'max:100'],
            'section_images.*.items.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'content.sections.*.image' => ['nullable', 'string', 'max:2048'],
            'content.sections.*.image_alt' => ['nullable', 'string', 'max:1000'],
            'content.sections.*.items.*.image' => ['nullable', 'string', 'max:2048'],
            'content.sections.*.items.*.image_alt' => ['nullable', 'string', 'max:1000'],
            'team_photos' => ['sometimes', 'array', 'max:100'],
            'team_photos.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'hero_video' => [Rule::prohibitedIf(! $isHome), 'nullable', 'file', 'mimetypes:video/mp4,video/webm', 'max:20480'],
            'remove_hero_video' => ['sometimes', 'boolean'],
            'hero_uploads' => ['sometimes', 'array', 'max:10'],
            'hero_uploads.*' => $isHome
                ? ['nullable', 'file', 'mimetypes:video/mp4,video/webm', 'max:20480']
                : ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'content.hero.slides' => ['sometimes', 'array', 'max:10'],
            'content.hero.slides.*' => ['array:url,alt'],
            'content.hero.slides.*.url' => ['nullable', 'string', Rule::in(array_filter($allowedUrls))],
            'content.hero.slides.*.alt' => ['nullable', 'string', 'max:1000'],
            'content' => ['nullable', 'array'],
            'content.map' => ['sometimes', 'array:name,address,embed_url,directions_url'],
            'content.map.name' => ['nullable', 'string', 'max:255'],
            'content.map.address' => ['nullable', 'string', 'max:1000'],
            'content.map.embed_url' => ['nullable', 'url:https', 'max:5000', 'regex:~^https://(?:www\.)?google\.com/maps/embed(?:\?|/)[^\s]*$~'],
            'content.map.directions_url' => ['nullable', 'url:https', 'max:2048'],
            'content.faqs' => ['sometimes', 'array', 'max:100'],
            'content.faqs.*' => ['array'],
            'content.faqs.*.question' => ['required', 'string', 'max:1000'],
            'content.faqs.*.answer' => ['required', 'string', 'max:10000'],
            'content.hero' => ['sometimes', 'array'],
            'content.hero.badge' => ['sometimes', 'array'],
            'content.hero.primary_cta' => ['sometimes', 'array'],
            'content.hero.trust_badges' => ['sometimes', 'array'],
            'content.hero.trust_badges.*' => ['string', 'max:255'],
            'content.sections' => ['sometimes', 'array', 'max:100'],
            'content.sections.*' => ['array'],
            'content.sections.*.items' => ['sometimes', 'array', 'max:100'],
            'content.sections.*.items.*' => ['array'],
            'content.team' => ['sometimes', 'array', 'max:100'],
            'content.team.*' => ['array'],
            'content.team.*.tags' => ['sometimes', 'array'],
            'content.team.*.tags.*' => ['string', 'max:255'],
            'content.partners' => ['sometimes', 'array', 'max:100'],
            'content.partners.*' => ['array'],
            'content.contact' => ['sometimes', 'array'],
            'content.contact.email' => ['nullable', 'email', 'max:255'],
            'content.contact.phone' => ['nullable', 'string', 'max:50', 'regex:/^\+?(?=.*[0-9])[0-9 ().-]+$/'],
            'meta' => ['nullable', 'array'],
            'meta.*' => ['nullable', 'string', 'max:2000'],
            'meta.primary_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'meta.secondary_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ];
    }

    /** @return array<string, mixed> */
    public function pageData(): array
    {
        $data = $this->validated();
        // Keep custom JSON sections after validating the structures used by the editor.
        foreach (['content', 'meta'] as $field) {
            if ($this->has($field)) {
                $data[$field] = $this->input($field);
            }
        }

        return $data;
    }
}
