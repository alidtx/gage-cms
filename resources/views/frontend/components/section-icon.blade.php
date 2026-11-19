@php
    $icon = is_string($icon ?? null) ? trim($icon) : '';
    $classes = $icon;
    if (str_starts_with($icon, '<')) {
        $classes = preg_match('/^<i\b[^>]*\bclass\s*=\s*(["\'])(.*?)\1[^>]*>\s*<\/i>$/is', $icon, $match) ? $match[2] : '';
    }
    $tokens = preg_split('/\s+/', trim($classes), -1, PREG_SPLIT_NO_EMPTY);
    $safeTokens = array_values(array_filter($tokens, static fn ($token) => preg_match('/^(?:fas|far|fab|fa|fa-[a-z0-9-]+)$/', $token)));
    $isFontAwesome = count($safeTokens) > 0 && count($safeTokens) === count($tokens)
        && count(array_filter($safeTokens, static fn ($token) => str_starts_with($token, 'fa-'))) > 0;
    if ($isFontAwesome && !array_intersect($safeTokens, ['fa', 'fas', 'far', 'fab', 'fa-solid', 'fa-regular', 'fa-brands'])) {
        array_unshift($safeTokens, 'fa-solid');
    }
    $icons = [
        'hotel' => 'M5 22V2h14v20H5Zm4-16h6m-6 4h6m-6 4h2m1 4v4',
        'bank' => 'M3 10h18L12 3 3 10Zm2 3v5m5-5v5m4-5v5m5-5v5M3 21h18',
        'factory' => 'M3 21V3h4v9l5-3v3l9-3v12H3Zm4-5h1m4 0h1m4 0h1',
        'building' => 'M4 21V7h16v14H4Zm5-14V3h6v4M8 11h1m6 0h1m-8 4h1m6 0h1m-4 3v3',
    ];

@endphp
@if (preg_match('~^/storage/pages/[0-9]+/sections/[a-zA-Z0-9-]+\.svg$~', $icon))
    <img src="{{ $icon }}" alt="" aria-hidden="true" style="width:25px;height:25px;max-width:100%;max-height:100%;object-fit:contain;" loading="lazy">
@elseif ($isFontAwesome)
    <i class="{{ implode(' ', $safeTokens) }}" aria-hidden="true"></i>
@elseif (isset($icons[$icon]))
    <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icons[$icon] }}" /></svg>
@else
    {{ $icon }}
@endif
