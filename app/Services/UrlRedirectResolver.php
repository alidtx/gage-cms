<?php

namespace App\Services;

use App\Models\UrlRedirect;
use Illuminate\Support\Facades\Cache;

class UrlRedirectResolver
{
    public function localPath(string $url): ?string
    {
        $parts = parse_url($url);
        if ($parts === false) {
            return null;
        }
        if (isset($parts['host']) && ! in_array(strtolower($parts['host']), [strtolower((string) parse_url(config('app.url'), PHP_URL_HOST)), strtolower(request()->getHost())], true)) {
            return null;
        }

        return $this->normalizePath($parts['path'] ?? '/');
    }

    public function normalizePath(string $path): string
    {
        return '/'.trim($path, '/');
    }

    public function reserved(string $path): bool
    {
        $path = strtolower(rawurldecode($path));
        foreach (['backend', 'dashboard', 'api', 'login', 'logout', 'register', 'forgot-password', 'reset-password', 'verify-email', 'confirm-password', 'password', 'email', 'up', 'storage', 'build', 'assets', 'vendor', 'service-icons', 'entity-images', 'page-hero-images', 'seo-images'] as $prefix) {
            if ($path === '/'.$prefix || str_starts_with($path, '/'.$prefix.'/')) {
                return true;
            }
        }

        return preg_match('~\.(?:css|js|map|png|jpe?g|svg|webp|gif|ico|woff2?|ttf|mp4|pdf)$~i', $path) === 1
            || preg_match('~^/news/[^/]+/image/~', $path) === 1;
    }

    public function validUrl(string $url): bool
    {
        if (preg_match('/[\s\\\\<>"\x00-\x1f\x7f]/', $url) || preg_match('/%(?:0[ad]|2f|5c)/i', $url)) {
            return false;
        }
        $parts = parse_url($url);
        if ($parts === false || isset($parts['user']) || isset($parts['pass'])) {
            return false;
        }
        if (str_starts_with($url, '/')) {
            if (str_starts_with($url, '//')) {
                return false;
            }
        } elseif (! filter_var($url, FILTER_VALIDATE_URL) || ! in_array($parts['scheme'] ?? '', ['http', 'https'], true)) {
            return false;
        }
        foreach (explode('/', rawurldecode($parts['path'] ?? '')) as $segment) {
            if (in_array($segment, ['.', '..'], true)) {
                return false;
            }
        }

        return true;
    }

    /** @return array<string, array{destination: string, status_code: int}> */
    public function active(): array
    {
        return Cache::remember('url-redirects.active', 300, fn () => UrlRedirect::where('is_active', true)
            ->get(['source_path', 'destination', 'status_code'])->keyBy('source_path')
            ->map(fn (UrlRedirect $redirect) => ['destination' => $redirect->destination, 'status_code' => $redirect->status_code])->all());
    }

    public function withQuery(string $destination, string $incoming): string
    {
        $parts = explode('#', $destination, 2);
        $url = explode('?', $parts[0], 2);
        parse_str($incoming, $query);
        parse_str($url[1] ?? '', $explicit);
        $query = http_build_query(array_replace($query, $explicit));

        return $url[0].($query !== '' ? '?'.$query : '').(isset($parts[1]) ? '#'.$parts[1] : '');
    }
}
