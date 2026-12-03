<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Services\FrontendHero;
use App\Services\FrontendSeo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceDetailController extends Controller
{
    public function show(Request $request, string $company, string $slug, FrontendHero $heroes, FrontendSeo $seo): View
    {
        $service = Service::active()->with(['entity', 'pageContent.media'])->where('slug', $slug)
            ->whereHas('entity', fn ($query) => $query->where('is_active', true)->whereIn('slug', [$company, str_replace('-', '_', $company)]))->firstOrFail();
        $theme = substr($company, 5);
        $page = $service->pageContent;
        if (! $page?->is_active) {
            $method = match ($company) {
                'gage-security' => 'gageSecurityDetail',
                'gage-fire-safety' => 'gageFireSafetyDetail',
                'gage-technology' => 'gageTechnologyDetail',
            };

            return app(FrontendController::class)->$method($request, $heroes, $seo)
                ->with('pageSeo', ['title' => $service->title.' | '.$service->entity->name, 'description' => $service->description]);
        }

        return view('frontend.pages.service-detail', [
            'service' => $service, 'content' => $page->content ?? [], 'companyTheme' => $theme,
            'heroContent' => array_replace(['heading' => [['text' => $service->title]], 'description' => '', 'image' => null, 'buttons' => [null, null], 'breadcrumb' => ['title' => $service->title, 'class' => 'mb-10 flex flex-wrap gap-2 text-xs text-white/70', 'parents' => [['label' => $service->entity->name, 'url' => url('/'.$company)]]]], $heroes->forRecord($page)),
            'pageSeo' => $seo->forRecord($page, ['title' => $service->title.' | '.$service->entity->name, 'description' => $service->description]),
        ]);
    }
}
