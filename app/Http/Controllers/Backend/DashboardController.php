<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use App\Models\Entity;
use App\Models\News;
use App\Models\PageContent;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $routes = $request->user()->cmsRoutes();
        $canView = fn (string $module): bool => in_array("backend.$module.index", $routes, true);

        return Inertia::render('Dashboard', [
            'stats' => [
                'pages' => $canView('pages') ? PageContent::count() : null,
                'entities' => $canView('entities') ? Entity::where('is_active', true)->count() : null,
                'news' => $canView('news') ? News::where('status', 'published')->count() : null,
                'messages' => $canView('contact-submissions') ? ContactSubmission::count() : null,
            ],
            'recentMessages' => $canView('contact-submissions') ? ContactSubmission::latest('id')->limit(5)->get(['id', 'full_name', 'subject', 'created_at']) : null,
            'latestNews' => $canView('news') ? News::with('category:id,name')->latest('id')->limit(5)->get(['id', 'title', 'status', 'news_category_id']) : null,
            'recentPages' => $canView('pages') ? PageContent::orderByDesc('updated_at')->orderByDesc('id')->limit(5)->get(['id', 'name', 'page', 'updated_at']) : null,
        ]);
    }
}
