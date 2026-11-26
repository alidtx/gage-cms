@php
    $section = $section ?? [];
    $buttonUrl = $section['button_url'] ?? route('frontend.gage-project-client');
    if (!is_string($buttonUrl) || !preg_match('~^(?:/(?!/)|https?://|#[a-zA-Z0-9_-]+$)~', $buttonUrl) || preg_match('/[\\\\\x00-\x20]/', $buttonUrl)) {
        $buttonUrl = route('frontend.gage-project-client');
    }
@endphp
        <div id="projects" class="mt-[120px] grid overflow-hidden rounded-[24px] bg-black text-white lg:grid-cols-2">
            <div class="p-9 sm:p-16">
                <p class="eyebrow">
                    <span>
                    </span>{{ $section['eyebrow'] ?? 'PROJECTS & CLIENTS' }}
                </p>
                <h2 class="mt-6">{{ $section['title'] ?? 'Trusted across the atolls.' }}</h2>
                <p class="mt-5 text-lg leading-[1.65] text-[#b9bec4]">{{ $section['subtitle'] ?? 'From Haa Alifu to Gaafu Alifu, GAGE protects many of the Maldives’ best-known resorts, banks, hospitals and public buildings.' }}</p>
                <div class="my-10 grid grid-cols-2 gap-6">
                    <div class="border-t-2 border-white pt-6">
                        <strong class="text-[52px] leading-none">{{ $section['items'][0]['value'] ?? $section['Number'] ?? 32 }}</strong>
                        <p class="mt-2 text-sm leading-5 text-[#b9bec4]">{{ $section['items'][0]['description'] ?? $section['stat_1_description'] ?? 'Resorts with fire safety systems installed by GAGE' }}</p>
                    </div>
                    <div class="border-t-2 border-white pt-6">
                        <strong class="text-[52px] leading-none">{{ $section['items'][1]['value'] ?? $section['number'] ?? 21 }}</strong>
                        <p class="mt-2 text-sm leading-5 text-[#b9bec4]">{{ $section['items'][1]['description'] ?? $section['stat_2_description'] ?? 'Selected buildings and facilities' }}</p>
                    </div>
                </div>
                <a href="{{ $buttonUrl }}" class="button button-light">{{ $section['button_label'] ?? 'View projects & clients' }}<svg
                        xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="lucide lucide-arrow-right">
                        <path d="M5 12h14">
                        </path>
                        <path d="m12 5 7 7-7 7">
                        </path>
                    </svg>
                </a>
            </div>
            <img width="640" height="648" decoding="async" class="h-full min-h-[420px] w-full object-cover"
                alt="Map of Maldives atolls showing GAGE project locations" loading="lazy"
                src="{{ asset('assets/map.png') }}">
        </div>
