@php
    $logos = collect($partners ?? [])->filter(fn ($partner) => is_string($partner['logo'] ?? null)
        && preg_match('~^(?:/(?!/)|https?://)~i', $partner['logo']));
    $trackId = 'partner-track-'.\Illuminate\Support\Str::uuid();
@endphp
@if ($logos->isNotEmpty())
    <section class="{{ $sectionClass ?? 'container pb-[120px]' }}">
        @if (!empty($eyebrow))
            <p class="eyebrow"><span></span>{{ $eyebrow }}</p>
        @endif
        @if (!empty($heading))
            <h2 class="max-w-[800px]">{{ $heading }}</h2>
        @endif
        @if (!empty($caption))
            <p class="mb-6 text-center text-base font-bold">{{ $caption }}</p>
        @endif
        <div class="brand-carousel {{ $carouselClass ?? 'mt-12' }}" data-brand-carousel role="region" aria-label="{{ $label ?? 'Partner logos' }}">
            <button class="brand-carousel-arrow" type="button" data-brand-previous aria-label="Previous partners" aria-controls="{{ $trackId }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5m6 6-6-6 6-6"/></svg></button>
            <div class="brand-carousel-track" id="{{ $trackId }}" tabindex="0" aria-label="Partner logos">
                @foreach ($logos as $partner)
                    <div class="flex h-20 items-center justify-center rounded-lg border border-[#dfe2e7] px-4">
                        <img src="{{ $partner['logo'] }}" alt="{{ $partner['name'] ?? 'Partner logo' }}" class="max-h-14 max-w-full object-contain" loading="lazy">
                    </div>
                @endforeach
            </div>
            <button class="brand-carousel-arrow" type="button" data-brand-next aria-label="Next partners" aria-controls="{{ $trackId }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></button>
        </div>
    </section>
@endif
