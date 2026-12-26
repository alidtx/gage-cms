<?php

namespace App\View\Composers;

use App\Models\PageContent;
use Illuminate\View\View;

class TopbarComposer
{
    public function compose(View $view): void
    {
        $data = $view->getData();
        $slug = PageContent::COMPANY_PAGES[$data['companyTheme'] ?? ''] ?? null;
        $company = $slug ? PageContent::where('is_active', true)
            ->whereIn('page', [$slug, str_replace('_', '-', $slug)])
            ->orderByRaw('case when page = ? then 0 else 1 end', [$slug])
            ->first(['content']) : null;

        $servicePage = request()->routeIs('frontend.services.show') ? ($data['service']->pageContent ?? null) : null;
        $contact = $servicePage?->is_active ? data_get($servicePage->content, 'contact') : [];

        $view->with([
            'topbarEmail' => $this->firstFilled($data['topbarEmail'] ?? null, $contact['email'] ?? null, $company->content['contact']['email'] ?? null, $data['globalSetting']->contact_email ?? null),
            'topbarPhone' => $this->firstFilled($data['topbarPhone'] ?? null, $contact['phone'] ?? null, $company->content['contact']['phone'] ?? null, $data['globalSetting']->contact_phone ?? null),
        ]);
    }

    private function firstFilled(mixed ...$values): string
    {
        foreach ($values as $value) {
            if (is_string($value) && trim($value) !== '') {
                return trim($value);
            }
        }

        return '';
    }
}
