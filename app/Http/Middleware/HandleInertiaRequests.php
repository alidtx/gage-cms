<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $routes = $request->user()?->cmsRoutes() ?? [];

        return [
            ...parent::share($request),
            'notificationFeed' => fn () => in_array('backend.notifications.index', $routes, true) ? [
                'unreadCount' => $request->user()->unreadNotifications()->count(),
                'items' => $request->user()->notifications()->latest()->limit(8)->get()->map(fn ($notification) => [
                    'id' => $notification->id,
                    'title' => $notification->data['title'] ?? 'Notification',
                    'message' => $notification->data['message'] ?? '',
                    'time' => $notification->created_at->diffForHumans(),
                    'unread' => $notification->read_at === null,
                ]),
            ] : null,
            'auth' => [
                'user' => $request->user()?->withoutRelations(),
                'cmsRoutes' => $routes,
                'canManageUsers' => $request->user()?->can('manage-users') ?? false,
            ],
        ];
    }
}
