<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Entity;
use App\Models\Industry;
use App\Services\FrontendHero;
use App\Services\FrontendSeo;
use Illuminate\Contracts\View\View;

class IndustryController extends Controller
{
    public function index(FrontendSeo $seo): View
    {
        return view('frontend.pages.industries-index', [
            'navigationIndustries' => Industry::published()->orderBy('id')->get(),
            'pageSeo' => $seo->forPage('industries', ['title' => 'Industries | GAGE']),
        ]);
    }

    public function show(string $slug, FrontendHero $heroes, FrontendSeo $seo): View
    {
        $industry = Industry::published()->with('pageContent.media')->where('slug', $slug)->firstOrFail();
        $page = $industry->pageContent;

        return view('frontend.pages.industry', [
            'industry' => $industry,
            'content' => $page->content ?? [],
            'heroContent' => $heroes->forRecord($page),
            'pageSeo' => $seo->forRecord($page, ['title' => $industry->title.' | GAGE']),
            'entities' => Entity::active()->ordered()->with('media')->get()->keyBy('category'),
        ]);
    }
}
