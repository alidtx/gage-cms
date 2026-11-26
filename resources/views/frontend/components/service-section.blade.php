@php
    $type = $section['type'] ?? 'cards';
    $text = static fn ($value) => is_string($value) ? trim($value) : '';
    $safeUrl = static fn ($value) => is_string($value) && preg_match('~^(?:/(?!/)|https?://)~i', $value) && !preg_match('/[\\\x00-\x20]/', $value);
@endphp
@if ($text($section['title'] ?? '') !== '')<h2>{{ $section['title'] }}</h2>@endif
@if ($text($section['subtitle'] ?? '') !== '')<p class="section-intro" style="white-space:pre-line">{{ $section['subtitle'] }}</p>@endif
<div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($section['items'] ?? [] as $item)
        <article class="rounded-xl border border-[#dfe2e7] p-6">
            @if ($type === 'image_cards' && $safeUrl($item['image'] ?? null))<img src="{{ $item['image'] }}" alt="{{ $item['image_alt'] ?? '' }}" class="mb-5 w-full rounded-xl" loading="lazy">@endif
            @if (!empty($item['icon']))@include('frontend.components.section-icon', ['icon' => $item['icon']])@endif
            @if ($type === 'statistics' && isset($item['number']))<p class="text-4xl font-bold">{{ $item['number'] }}</p>@endif
            @if (!empty($item['title']))<h3 class="mt-4 text-xl font-bold">{{ $item['title'] }}</h3>@endif
            @if (!empty($item['description']))<p class="mt-3 text-muted" style="white-space:pre-line">{{ $item['description'] }}</p>@endif
        </article>
    @endforeach
</div>
@if ($type === 'cta' && $safeUrl($section['link'] ?? null))<a class="button button-dark mt-6" href="{{ $section['link'] }}">{{ $section['button_text'] ?? 'Contact us' }}</a>@endif
