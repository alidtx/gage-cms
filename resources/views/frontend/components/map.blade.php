@php
    $embed = $map['embed_url'] ?? '';
    $embed = is_string($embed) && preg_match('~^https://(?:www\.)?google\.com/maps/embed(?:\?|/)[^\s]*$~', $embed) ? $embed : '';
    $directions = $map['directions_url'] ?? '';
    $directions = is_string($directions) && filter_var($directions, FILTER_VALIDATE_URL) && parse_url($directions, PHP_URL_SCHEME) === 'https' ? $directions : '';
    $image = $map['image'] ?? '';
@endphp
@if ($embed || $image)
    <div class="relative mt-24 h-[360px] overflow-hidden rounded-[16px] sm:h-[460px]" aria-label="{{ $map['name'] ?? 'Location map' }}">
        @if ($embed)
            <iframe src="{{ $embed }}" title="{{ ($map['name'] ?? '') ?: 'Location map' }}" class="h-full w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        @else
            <img src="{{ $image }}" alt="{{ $map['name'] ?? 'Location map' }}" class="h-full w-full object-cover object-[70%_50%]" loading="lazy">
        @endif
        @if (!empty($map['name']) || !empty($map['address']) || $directions)
            <div class="pointer-events-none absolute bottom-4 left-4 right-4 sm:bottom-auto sm:left-1/2 sm:right-auto sm:top-1/3">
                <div class="pointer-events-auto rounded-xl bg-white p-5 shadow-sm sm:w-[300px]">
                    @if (!empty($map['name']))
                        <h2 class="!mt-0 !text-base !tracking-normal">{{ $map['name'] }}</h2>
                    @endif
                    @if (!empty($map['address']))
                        <p class="mt-1 text-sm text-muted">{{ $map['address'] }}</p>
                    @endif
                    @if ($directions)
                        <a href="{{ $directions }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex items-center gap-2 text-sm font-bold">Get directions
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" /></svg>
                        </a>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endif
