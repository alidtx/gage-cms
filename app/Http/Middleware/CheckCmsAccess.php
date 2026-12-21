<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckCmsAccess
{
    private const ACCESS_DENIED = 'You don’t have sufficient permissions to view this page or perform this action. Please contact your administrator to request access.';

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $routes = $request->user()->cmsRoutes();
        abort_unless(in_array($request->route()->getName(), $routes, true), 403, self::ACCESS_DENIED);

        $target = $request->route('user');
        if ($target instanceof User && ! $request->user()->can('manage-users') && ! $target->is($request->user())) {
            abort_if($target->id === (int) config('access.user_manager_id') || array_diff($target->cmsRoutes(), $routes) !== [], 403, self::ACCESS_DENIED);
        }

        return $next($request);
    }
}
