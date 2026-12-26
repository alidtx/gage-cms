<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\Entity;
use App\Models\News;
use App\Models\PageContent;
use App\Models\Service;
use App\Models\Solution;
use App\Services\FrontendHero;
use App\Services\FrontendSeo;
use App\Services\WeatherForecast;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FrontendController extends Controller
{
    public function home(Request $request, FrontendHero $heroes, FrontendSeo $seo): View
    {
        $recentNews = News::publiclyVisible()->with('category')
            ->orderByDesc('published_at')->orderByDesc('id')->limit(3)->get();

        $entities = Entity::active()->with('media')->ordered()->get();

        $homePage = PageContent::where('page', 'home')->where('is_active', true)->first();
        $partners = $homePage?->content['partners'] ?? [];
        $projectsSection = collect($homePage?->content['sections'] ?? [])->first(function (array $section): bool {
            $key = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '_', $section['key'] ?? ''), '_'));

            return $key === 'projects_clients';
        }) ?? [];

        return view('frontend.pages.home', [
            'topbarEmail' => $homePage?->content['contact']['email'] ?? null,
            'topbarPhone' => $homePage?->content['contact']['phone'] ?? null,
            'solutionCards' => Solution::published()->ordered()->get(),
            'projectsSection' => $projectsSection,
            'partners' => $partners,
            'entities' => $entities,
            'recentNews' => $recentNews,
            'heroContent' => $heroes->forPage('home'),
            'pageSeo' => $seo->forPage('home'),
        ]);
    }

    public function privacyPolicy(FrontendSeo $seo): View
    {
        return view('frontend.pages.privacy-policy', ['pageSeo' => $seo->forPage('privacy_policy', [
            'title' => 'Privacy Policy | GAGE',
            'description' => 'How GAGE collects, uses and protects your personal information when you use gage.com.mv.',
        ])]);
    }

    public function about(Request $request, FrontendHero $heroes, FrontendSeo $seo): View
    {
        $page = PageContent::where('page', 'about')->where('is_active', true)->first();

        return view('frontend.pages.about', ['partners' => $page?->content['partners'] ?? [], 'teamMembers' => $page ? ($page->content['team'] ?? []) : null, 'heroContent' => $heroes->forPage('about'), 'pageSeo' => $seo->forPage('about')]);
    }

    public function gageSecurity(Request $request, FrontendHero $heroes, FrontendSeo $seo, WeatherForecast $weather): View
    {
        return view('frontend.pages.gage-security', ['forecast' => $weather->days(), 'services' => $this->companyServices('gage_security'), 'companyTheme' => 'security', 'heroContent' => $heroes->forPage('gage_security'), 'pageSeo' => $seo->forPage('gage_security')]);
    }

    public function gageSecurityDetail(Request $request, FrontendHero $heroes, FrontendSeo $seo): View
    {
        return view('frontend.pages.gage-security-detail', ['whySection' => $this->pageSection('gage-security-detail', 'why_gage_security'), 'audienceSection' => $this->pageSection('gage-security-detail', 'who_we_serve'), 'includedSection' => $this->pageSection('gage-security-detail', 'whats_included'), 'faqs' => $this->pageFaqs('gage-security-detail'), 'services' => $this->companyServices('gage_security'), 'companyTheme' => 'security', 'heroContent' => $heroes->forPage('gage-security-detail'), 'pageSeo' => $seo->forPage('gage-security-detail')]);
    }

    public function gageFireSafety(Request $request, FrontendHero $heroes, FrontendSeo $seo): View
    {
        return view('frontend.pages.gage-fire-safety', ['services' => $this->companyServices('gage_fire_safety'), 'companyTheme' => 'fire-safety', 'heroContent' => $heroes->forPage('gage_fire_safety'), 'pageSeo' => $seo->forPage('gage_fire_safety')]);
    }

    public function gageFireSafetyDetail(Request $request, FrontendHero $heroes, FrontendSeo $seo): View
    {
        return view('frontend.pages.gage-fire-safety-detail', ['whySection' => $this->pageSection('gage-fire-safety-detail', 'why_gage_fire_safety'), 'audienceSection' => $this->pageSection('gage-fire-safety-detail', 'who_we_serve'), 'includedSection' => $this->pageSection('gage-fire-safety-detail', 'whats_included'), 'faqs' => $this->pageFaqs('gage-fire-safety-detail'), 'services' => $this->companyServices('gage_fire_safety'), 'companyTheme' => 'fire-safety', 'heroContent' => $heroes->forPage('gage-fire-safety-detail'), 'pageSeo' => $seo->forPage('gage-fire-safety-detail')]);
    }

    public function gageTrainingInstruction(Request $request, FrontendHero $heroes, FrontendSeo $seo): View
    {
        $trainingNews = News::publiclyVisible()->with('category')
            ->whereHas('category', fn ($query) => $query->where('slug', 'program_and_training'))
            ->orderByDesc('published_at')->orderByDesc('id')->limit(3)->get();

        $page = PageContent::where('page', 'gage_training_instruction')->where('is_active', true)->first()
            ?? PageContent::where('page', 'gage-training-instruction')->where('is_active', true)->first();

        return view('frontend.pages.gage-training-instruction', ['teamMembers' => $page?->content['team'] ?? [], 'trainingNews' => $trainingNews, 'divisions' => Division::where('is_published', true)->withCount(['programmes' => fn ($query) => $query->published()])->orderBy('sort_order')->orderBy('number')->get(), 'companyTheme' => 'training', 'heroContent' => $heroes->forPage('gage_training_instruction'), 'pageSeo' => $seo->forPage('gage_training_instruction')]);
    }

    public function gageTechnology(Request $request, FrontendHero $heroes, FrontendSeo $seo): View
    {
        return view('frontend.pages.gage-technology', ['services' => $this->companyServices('gage_technology'), 'companyTheme' => 'technology', 'heroContent' => $heroes->forPage('gage_technology'), 'pageSeo' => $seo->forPage('gage_technology')]);
    }

    public function gageTechnologyDetail(Request $request, FrontendHero $heroes, FrontendSeo $seo): View
    {
        return view('frontend.pages.gage-technology-details', ['whySection' => $this->pageSection('gage-technology-detail', 'why_gage_technology'), 'audienceSection' => $this->pageSection('gage-technology-detail', 'who_we_serve'), 'includedSection' => $this->pageSection('gage-technology-detail', 'whats_included'), 'faqs' => $this->pageFaqs('gage-technology-detail'), 'services' => $this->companyServices('gage_technology'), 'companyTheme' => 'technology', 'heroContent' => $heroes->forPage('gage-technology-detail'), 'pageSeo' => $seo->forPage('gage-technology-detail')]);
    }

    public function gageProjectClient(Request $request, FrontendHero $heroes, FrontendSeo $seo): View
    {
        return view('frontend.pages.gage-project-client', ['heroContent' => $heroes->forPage('gage_project_client'), 'pageSeo' => $seo->forPage('gage_project_client')]);
    }

    /** @return array<string, mixed>|null */
    private function pageSection(string $slug, string $key): ?array
    {
        $page = PageContent::where('page', str_replace('-', '_', $slug))->where('is_active', true)->first()
            ?? PageContent::where('page', $slug)->where('is_active', true)->first();

        foreach ($page?->content['sections'] ?? [] as $section) {
            if (is_array($section) && ($section['key'] ?? '') === $key) {
                return $section;
            }
        }

        return null;
    }

    /** @return list<array{question: string, answer: string}> */
    private function pageFaqs(string $slug): array
    {
        $page = PageContent::where('page', str_replace('-', '_', $slug))->where('is_active', true)->first()
            ?? PageContent::where('page', $slug)->where('is_active', true)->first();
        $faqs = $page?->content['faqs'] ?? [];

        if (! is_array($faqs)) {
            return [];
        }

        return array_values(array_filter($faqs, static fn (mixed $faq): bool => is_array($faq)
            && is_string($faq['question'] ?? null) && trim($faq['question']) !== ''
            && is_string($faq['answer'] ?? null) && trim($faq['answer']) !== ''));
    }

    /** @return Collection<int, Service> */
    private function companyServices(string $slug): Collection
    {
        return Service::active()->with(['media', 'entity'])->whereHas('entity', fn ($query) => $query->active()->whereIn('slug', [$slug, str_replace('_', '-', $slug)]))->orderBy('id')->get();
    }
}
