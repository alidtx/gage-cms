@php
    $text = static fn ($value) => is_string($value) ? trim($value) : '';
    $title = $text($section['title'] ?? '');
    $subtitle = $text($section['subtitle'] ?? '');
    $image = $text($section['image'] ?? '');
    $image = preg_match('~^(?:/(?!/)|https?://)~i', $image) && !preg_match('/[\\\\\x00-\x20]/', $image) ? $image : '';
    $items = array_filter(is_array($section['items'] ?? null) ? $section['items'] : [], static fn ($item) => is_array($item) && (trim(is_string($item['title'] ?? null) ? $item['title'] : '') !== '' || trim(is_string($item['description'] ?? null) ? $item['description'] : '') !== ''));
    [$accent, $tint] = match ($companyTheme ?? 'security') {
        'fire-safety' => ['#c61026', '#f8dfe3'],
        'technology' => ['#197379', '#e0edef'],
        default => ['#000000', '#e9ebef'],
    };
@endphp
@if ($title !== '' || $subtitle !== '' || $image !== '' || count($items))
    <div class="grid items-start gap-12 {{ $image !== '' ? 'lg:grid-cols-2 lg:gap-24' : '' }}" data-section-key="whats_included">
        <div>
            <p class="eyebrow"><span></span>{{ $text($section['eyebrow'] ?? '') ?: 'WHAT’S INCLUDED' }}</p>
            @if ($title !== '')
                <h2 style="white-space:pre-line;">{{ $title }}</h2>
            @endif
            @if ($subtitle !== '')
                <div class="mt-6 space-y-5 text-base leading-[1.8] text-muted">
                    @foreach (preg_split('/\R\s*\R/', $subtitle) as $paragraph)
                        <p style="white-space:pre-line;">{{ $paragraph }}</p>
                    @endforeach
                </div>
            @endif
            @if (count($items))
                <ul class="mt-7 space-y-3 text-sm leading-6 text-muted">
                    @foreach ($items as $item)
                        <li class="flex gap-3">
                            <span class="mt-1 flex h-4 w-4 shrink-0 items-center justify-center rounded-full text-xs font-extrabold" style="color:{{ $accent }};background:{{ $tint }};" aria-hidden="true">@include('frontend.components.section-icon', ['icon' => $text($item['icon'] ?? '') ?: '✓'])</span>
                            <div style="overflow-wrap:anywhere;">
                                {{ $text($item['title'] ?? '') ?: $text($item['description'] ?? '') }}
                                @if ($text($item['title'] ?? '') !== '' && $text($item['description'] ?? '') !== '')
                                    <p style="white-space:pre-line;">{{ $item['description'] }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
        @if ($image !== '')
            <img src="{{ $image }}" alt="{{ $text($section['image_alt'] ?? '') }}" width="722" height="670"
                class="aspect-[1.08] w-full rounded-[16px] object-cover" loading="lazy">
        @endif
    </div>
@endif
