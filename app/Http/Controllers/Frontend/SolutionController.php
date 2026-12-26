<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Entity;
use App\Models\Solution;
use App\Services\FrontendHero;
use App\Services\FrontendSeo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SolutionController extends Controller
{
    public function redirectLegacy(Request $request, ?string $slug = null): RedirectResponse
    {
        $destination = $slug === null ? route('frontend.industries') : route('frontend.industries.show', $slug);
        $query = $request->getQueryString();

        return redirect()->to($destination.($query === null ? '' : '?'.$query), 301);
    }

    public function index(FrontendHero $heroes, FrontendSeo $seo): View
    {
        return view('frontend.pages.solutions-index', [
            'solutions' => Solution::published()->ordered()->get(),
            'pageSeo' => $seo->forPage('solutions', ['title' => 'Industries | GAGE']),
        ]);
    }

    public function show(string $slug, FrontendHero $heroes, FrontendSeo $seo): View
    {
        $solution = Solution::published()->with('pageContent.media')->where('slug', $slug)->firstOrFail();
        $page = $solution->pageContent;

        return view('frontend.pages.solution', [
            'solution' => $solution, 'content' => $page->content ?? [],
            'heroContent' => $heroes->forRecord($page),
            'pageSeo' => $seo->forRecord($page, ['title' => $solution->title.' | GAGE', 'description' => $solution->short_description]),
            'solutionEntities' => Entity::active()->ordered()->with('media')->get()->keyBy('category'),
        ]);
    }
}
