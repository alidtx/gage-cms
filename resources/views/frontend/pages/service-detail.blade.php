@extends('frontend.layouts.app')
@section('content')
    @include('frontend.components.service-hero-'.$companyTheme)
    @foreach ($content['sections'] ?? [] as $section)
        @php
            $key = $section['key'] ?? '';
            $type = $section['type'] ?? 'cards';
        @endphp
        @if (!empty($section['title']) || !empty($section['subtitle']) || !empty($section['image']) || !empty($section['items']))
        <section class="section container">
            @if ($key === 'whats_included' || $type === 'text_image')
                @include('frontend.components.whats-included', ['section' => $section])
            @elseif (str_starts_with($key, 'why_') || $type === 'benefits')
                @include('frontend.components.why-gage', ['section' => $section])
            @elseif ($type === 'cards' || $key === 'who_we_serve')
                @include('frontend.components.who-we-serve', ['section' => [...$section, 'eyebrow' => $section['eyebrow'] ?? strtoupper(str_replace('_', ' ', $key))]])
            @else
                @include('frontend.components.service-section', ['section' => $section])
            @endif
        </section>
        @endif
    @endforeach
    @include('frontend.components.team', ['members' => $content['team'] ?? []])
    @include('frontend.components.partners', ['partners' => $content['partners'] ?? []])
    @if (!empty($content['faqs']))
        <section class="section container">@include('frontend.components.faq', ['faqs' => $content['faqs']])</section>
    @endif
    @if (!empty($content['map']['embed_url']))
        <section class="section container">@include('frontend.components.map', ['map' => $content['map']])</section>
    @endif
@endsection
