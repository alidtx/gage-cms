@extends('frontend.layouts.app')
@section('content')
    @include('frontend.components.hero', [
        'hero' => \App\Services\FrontendHero::merge(
            [
                'variant' => 'split',
                'section_class' => 'bg-black text-white ZoomOutAnimation',
                'container_class' => 'container pb-20 pt-10',
                'grid_class' => 'grid items-center gap-14 lg:grid-cols-[1.2fr_1fr] lg:gap-24',
                'heading_class' => 'mt-7 text-[38px] font-bold leading-[1.1] tracking-[-1px] sm:text-[56px]',
                'heading' => [['text' => $solution->title]],
                'description' => '',
                'description_class' => 'mt-6 max-w-[680px] text-lg leading-[1.7] text-[#b9bec4]',
                'eyebrow' => 'INDUSTRIES',
                'eyebrow_class' => 'eyebrow',
                'image' => [
                    'src' => 'assets/about-0.jpg',
                    'width' => 722,
                    'height' => 1130,
                    'alt' => 'A protective GAGE shield over a Maldives island resort',
                    'class' => 'aspect-[1.45] w-full rounded-[16px] object-cover object-[50%_42%]',
                ],
                'breadcrumb' => ['title' => $solution->title, 'parents' => [['label' => 'Industries', 'url' => route('frontend.industries')]], 'class' => 'mb-10 flex gap-3 text-xs text-[#b9bec4]'],
            ],
            $heroContent),
    ])
@php
    $safeHref = static fn ($url) => is_string($url) && preg_match('~^(?:/(?!/)[^\s\\\\]*|https?://[^\s\\\\]+|tel:[+0-9-]+)$~i', $url);
@endphp
@foreach ($content['sections'] ?? [] as $section)
    @php $key = $section['key'] ?? ''; @endphp
    @if ($key === 'cta') @continue @endif
    @if (empty($section['title']) && empty($section['items']) && empty($section['subtitle'])) @continue @endif
    @switch($key)
        @case('challenges')
            <section class="section container">
                <p class="eyebrow"><span></span>{{ $section['eyebrow'] ?? '' }}</p>
                <h2>{{ $section['title'] ?? '' }}</h2>
                @if(!empty($section['subtitle']))<p class="section-intro">{{ $section['subtitle'] }}</p>@endif
                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($section['items'] ?? [] as $item)
                        <article class="rounded-[16px] border border-[#dfe2e7] p-7">
                            @if(!empty($item['icon']))<span class="mb-5 inline-flex h-[52px] w-[52px] items-center justify-center rounded-xl bg-[#e9ebef]">@include('frontend.components.section-icon', ['icon' => $item['icon']])</span>@endif
                            <h3 class="text-lg font-bold">{{ $item['title'] ?? '' }}</h3>
                            @if(!empty($item['description']))<p class="mt-3 text-base leading-7 text-muted">{{ $item['description'] }}</p>@endif
                        </article>
                    @endforeach
                </div>
            </section>
            @break
        @case('companies')
            <section class="section bg-[#f4f5f7]">
                <div class="container">
                    <p class="eyebrow"><span></span>{{ $section['eyebrow'] ?? '' }}</p>
                    <h2>{{ $section['title'] ?? '' }}</h2>
                    @if(!empty($section['subtitle']))<p class="section-intro">{{ $section['subtitle'] }}</p>@endif
                    <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach($section['items'] ?? [] as $item)
                            @php
                                $category = $item['category'] ?? '';
                                $company = [
                                    'security' => ['#000000', 'security', 'gage-security', 'GAGE Security'],
                                    'safety' => ['#c61026', 'fire', 'gage-fire-safety', 'GAGE Fire Safety'],
                                    'training' => ['#4800cc', 'training', 'gage-training-instruction', 'GAGE Training Institute'],
                                    'technology' => ['#197379', 'technology', 'gage-technology', 'GAGE Technology'],
                                ][$category] ?? null;
                                $entity = $solutionEntities->get($category);
                                $link = $entity?->meta['link'] ?? ($company ? route('frontend.'.$company[2]) : null);
                            @endphp
                            @if($company)
                            <article class="flex flex-col overflow-hidden rounded-[16px] border border-[#dfe2e7] bg-white">
                                <div class="flex h-[185px] items-center justify-center" style="background:{{ $company[0] }}">
                                    @if($entity?->media)
                                        <img src="{{ route('frontend.entity-image', $entity) }}" alt="{{ $entity->name }}" class="h-full w-full object-cover" loading="lazy">
                                    @else
                                        <img src="{{ asset('assets/'.$company[1].'-hero-logo.png') }}" alt="{{ $company[3] }}" class="h-[125px] w-[140px] object-contain" loading="lazy">
                                    @endif
                                </div>
                                <div class="flex flex-1 flex-col p-6">
                                    <ul class="space-y-3 text-sm leading-6 text-muted">
                                        @foreach(preg_split('/\r?\n/', (string) ($item['description'] ?? ''), -1, PREG_SPLIT_NO_EMPTY) as $bullet)
                                            <li class="flex gap-3"><span class="mt-1 flex h-4 w-4 shrink-0 items-center justify-center rounded-full text-xs font-extrabold" style="color:{{ $company[0] }};background:{{ $company[0] }}15" aria-hidden="true">✓</span>{{ $bullet }}</li>
                                        @endforeach
                                    </ul>
                                    @if($safeHref($link))<a href="{{ $link }}" class="mt-auto inline-flex items-center gap-2 pt-8 text-sm font-extrabold" style="color:{{ $company[0] }}">Explore <span aria-hidden="true">→</span></a>@endif
                                </div>
                            </article>
                            @endif
                        @endforeach
                    </div>
                </div>
            </section>
            @break
        @case('proof')
            <section class="section container">
                <div class="grid gap-10 rounded-[24px] bg-black p-10 text-white lg:grid-cols-[.75fr_1.7fr] lg:p-16">
                    <div class="self-center"><p class="text-[88px] font-extrabold leading-none tracking-[-3px]">{{ $section['number'] ?? '' }}</p><p class="mt-3 text-xl font-bold leading-7">{{ $section['title'] ?? '' }}</p></div>
                    <div><p class="text-xs font-bold tracking-[1.8px] text-white/60">{{ $section['eyebrow'] ?? '' }}</p>
                        <ul class="mt-6 grid gap-x-8 gap-y-5 text-sm font-bold sm:grid-cols-3">@foreach($section['items'] ?? [] as $item)<li>{{ $item['title'] ?? '' }}</li>@endforeach</ul>
                        @if(!empty($section['button_text']) && $safeHref($section['link'] ?? null))<a href="{{ $section['link'] }}" class="mt-10 inline-flex items-center gap-2 text-sm font-bold">{{ $section['button_text'] }} <span aria-hidden="true">→</span></a>@endif
                    </div>
                </div>
            </section>
            @break
        @case('process')
            <section class="section container">
                <p class="eyebrow"><span></span>{{ $section['eyebrow'] ?? '' }}</p><h2>{{ $section['title'] ?? '' }}</h2>
                @if(!empty($section['subtitle']))<p class="section-intro">{{ $section['subtitle'] }}</p>@endif
                <ol class="physical-process mt-16 grid gap-10 sm:grid-cols-2 lg:grid-cols-5">
                    @foreach($section['items'] ?? [] as $item)
                        <li class="relative"><span class="relative z-10 inline-flex h-14 w-14 items-center justify-center rounded-full bg-black text-sm font-bold text-white">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><h3 class="mt-7 text-base font-bold">{{ $item['title'] ?? '' }}</h3><p class="mt-3 text-sm leading-6 text-muted">{{ $item['description'] ?? '' }}</p></li>
                    @endforeach
                </ol>
            </section>
            @break
        @default
            <section class="section container">@include('frontend.components.service-section', ['section' => $section])</section>
    @endswitch
@endforeach
@include('frontend.components.partners', ['partners' => $content['partners'] ?? [], 'caption' => 'Trusted by Leading Organisations Across the Maldives'])
@include('frontend.components.team', ['members' => $content['team'] ?? []])
@if(!empty($content['faqs']))<section class="section container">@include('frontend.components.faq', ['faqs' => $content['faqs']])</section>@endif
@if(!empty($content['map']['embed_url']))<section class="section container">@include('frontend.components.map', ['map' => $content['map']])</section>@endif
@foreach($content['sections'] ?? [] as $section)
    @if(($section['key'] ?? '') === 'cta' && !empty($section['title']))
        <section class="section container">
            <div class="flex flex-col justify-between gap-9 rounded-[24px] bg-black px-9 py-16 text-white lg:flex-row lg:items-center lg:px-16">
                <div><h2 class="!mt-0">{{ $section['title'] }}</h2><p class="mt-5 max-w-[740px] text-base leading-7 text-white/70">{{ $section['subtitle'] ?? '' }}</p></div>
                <div class="flex flex-col gap-3 lg:min-w-[320px]">
                    @if(!empty($section['button_text']) && $safeHref($section['link'] ?? null))<a href="{{ $section['link'] }}" class="button button-light">{{ $section['button_text'] }} <span aria-hidden="true">→</span></a>@endif
                    @if(!empty($section['secondary_text']) && $safeHref($section['secondary_link'] ?? null))<a href="{{ $section['secondary_link'] }}" class="button button-outline">{{ $section['secondary_text'] }}</a>@endif
                </div>
            </div>
        </section>
    @endif
@endforeach
@endsection
