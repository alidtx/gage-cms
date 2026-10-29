@php
    $text = static fn ($value) => is_string($value) ? trim($value) : '';
    $title = $text($section['title'] ?? '');
    $subtitle = $text($section['subtitle'] ?? '');
    $label = match ($companyTheme ?? 'security') {
        'fire-safety' => 'WHY GAGE FIRE SAFETY',
        'technology' => 'WHY GAGE TECHNOLOGY',
        default => 'WHY GAGE SECURITY',
    };
    $items = array_filter(is_array($section['items'] ?? null) ? $section['items'] : [], static fn ($item) => is_array($item) && (trim(is_string($item['title'] ?? null) ? $item['title'] : '') !== '' || trim(is_string($item['description'] ?? null) ? $item['description'] : '') !== ''));
    [$accent, $tint] = match ($companyTheme ?? 'security') {
        'fire-safety' => ['#c61026', '#f8dfe3'],
        'technology' => ['#197379', '#e0edef'],
        default => ['#000000', '#e9ebef'],
    };
@endphp
@if ($title !== '' || $subtitle !== '' || count($items))
    <div data-section-key="{{ $section['key'] }}">
        <p class="eyebrow"><span></span>{{ $label }}</p>
        @if ($title !== '')<h2>{{ $title }}</h2>@endif
        @if ($subtitle !== '')<p class="section-intro" style="white-space:pre-line;">{{ $subtitle }}</p>@endif
        @if (count($items))
            <div class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($items as $item)
                    @php $icon = $text($item['icon'] ?? ''); @endphp
                    <article style="overflow-wrap:anywhere;">
                        @if ($icon !== '')
                            <span class="mb-5 inline-flex h-[52px] w-[52px] items-center justify-center rounded-xl" style="background:{{ $tint }};color:{{ $accent }};" aria-hidden="true">
                                @include('frontend.components.section-icon', ['icon' => $icon])
                            </span>
                        @endif
                        @if ($text($item['title'] ?? '') !== '')<h3 class="text-lg font-bold leading-6">{{ $item['title'] }}</h3>@endif
                        @if ($text($item['description'] ?? '') !== '')<p class="mt-3 text-sm leading-6 text-muted" style="white-space:pre-line;">{{ $item['description'] }}</p>@endif
                    </article>
                @endforeach
            </div>
        @endif
    </div>
@endif
