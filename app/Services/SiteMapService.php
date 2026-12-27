<?php

namespace App\Services;

use App\Models\Industry;
use App\Models\Service;
use App\Models\SiteMap;
use App\Models\Solution;
use DOMDocument;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SiteMapService
{
    public const DEFAULTS = [
        'Services' => ['priority' => '0.6', 'change_frequency' => 'weekly'],
        'Projects' => ['priority' => '0.4', 'change_frequency' => 'monthly'],
        'News & Insights' => ['priority' => '0.7', 'change_frequency' => 'daily'],
        'Careers' => ['priority' => '1.0', 'change_frequency' => 'monthly'],
        'Static Pages' => ['priority' => '0.8', 'change_frequency' => 'weekly'],
    ];

    public function settings(): Collection
    {
        $saved = SiteMap::query()->orderBy('id')->get()->keyBy('content_type');

        return collect(self::DEFAULTS)->map(function (array $defaults, string $type) use ($saved) {
            $setting = $saved->get($type);

            return [
                'content_type' => $type,
                'include' => $setting?->include ?? true,
                'priority' => $setting?->priority ?? $defaults['priority'],
                'change_frequency' => $setting?->change_frequency ?? $defaults['change_frequency'],
                'page_count' => count($this->paths($type)),
            ];
        })->values();
    }

    public function save(array $settings): void
    {
        DB::transaction(function () use ($settings) {
            foreach ($settings as $setting) {
                SiteMap::query()->updateOrCreate(
                    ['content_type' => $setting['content_type']],
                    collect($setting)->only(['include', 'priority', 'change_frequency'])->all(),
                );
            }
        });
    }

    public function generate(): array
    {
        $document = new DOMDocument('1.0', 'UTF-8');
        $document->formatOutput = true;
        $root = $document->createElementNS('http://www.sitemaps.org/schemas/sitemap/0.9', 'urlset');
        $document->appendChild($root);
        $seen = [];

        foreach ($this->settings()->where('include', true) as $setting) {
            foreach ($this->paths($setting['content_type']) as $path) {
                $location = rtrim(config('app.url'), '/').'/'.ltrim($path, '/');
                if (isset($seen[$location])) {
                    continue;
                }
                $seen[$location] = true;
                $url = $document->createElement('url');
                foreach (['loc' => $location, 'changefreq' => $setting['change_frequency'], 'priority' => $setting['priority']] as $name => $value) {
                    $element = $document->createElement($name);
                    $element->appendChild($document->createTextNode((string) $value));
                    $url->appendChild($element);
                }
                $root->appendChild($url);
            }
        }

        return ['xml' => $document->saveXML(), 'generated_at' => now()->toIso8601String()];
    }

    public function document(): array
    {
        return Cache::remember($this->cacheKey(), 3600, fn () => $this->generate());
    }

    public function regenerate(): void
    {
        Cache::put($this->cacheKey(), $this->generate(), 3600);
    }

    private function paths(string $type): array
    {
        $paths = config('sitemap.pages', [])[$type] ?? [];
        if ($type === 'Services') {
            $paths = [...$paths, ...Service::active()->with('entity')->whereHas('entity', fn ($query) => $query->where('is_active', true))->get()->map(fn (Service $service) => $service->detailPath())->filter()->all()];
        }

        if ($type === 'Static Pages') {
            $paths = [...$paths, route('frontend.solutions', [], false), ...Solution::published()->ordered()->get()->map(fn (Solution $solution) => $solution->detailPath())->all()];
            $paths = [...$paths, route('frontend.industries', [], false), ...Industry::published()->orderBy('id')->get(['slug'])->map(fn (Industry $industry) => $industry->detailPath())->all()];
        }

        return array_values(array_unique($paths));
    }

    private function cacheKey(): string
    {
        return 'sitemap:'.sha1(config('app.url').json_encode(config('sitemap.pages')).json_encode($this->paths('Services')).json_encode($this->paths('Static Pages')));
    }
}
