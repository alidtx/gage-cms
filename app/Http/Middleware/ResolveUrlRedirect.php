<?php

namespace App\Http\Middleware;

use App\Services\UrlRedirectResolver;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveUrlRedirect
{
    public function handle(Request $request, Closure $next): Response
    {
        $resolver = app(UrlRedirectResolver::class);
        $path = $resolver->normalizePath($request->getPathInfo());
        if (! in_array($request->method(), ['GET', 'HEAD'], true) || $resolver->reserved($path)) {
            return $next($request);
        }
        $redirects = $resolver->active();
        $rule = $redirects[$path] ?? null;
        if ($rule === null) {
            return $next($request);
        }
        $destination = $rule['destination'];
        $visited = [$path => true];
        $target = $resolver->localPath($destination);
        while ($target !== null && isset($redirects[$target])) {
            if (isset($visited[$target])) {
                return $next($request);
            }
            $visited[$target] = true;
            $target = $resolver->localPath($redirects[$target]['destination']);
        }
        if (! $resolver->validUrl($destination) || ($target !== null && isset($visited[$target]))) {
            return $next($request);
        }

        return redirect()->away($resolver->withQuery($destination, $request->getQueryString() ?? ''), $rule['status_code']);
    }
}
