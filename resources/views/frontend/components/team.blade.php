@if (count($members ?? []))
    <section class="{{ $sectionClass ?? 'section container' }}">
        @if (!empty($eyebrow))
            <p class="eyebrow"><span></span>{{ $eyebrow }}</p>
        @endif
        @if (!empty($heading))
            <h2>{{ $heading }}</h2>
        @endif
        @if (!empty($description))
            <p class="section-intro max-w-[930px]">{{ $description }}</p>
        @endif
        <div class="mt-14 grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($members as $member)
                @php
                    $memberColor = $member['color'] ?? $accentColor ?? '#000000';
                    $memberColor = preg_match('/^#[0-9a-fA-F]{6}$/', $memberColor) ? $memberColor : '#000000';
                    $photo = $member['image'] ?? '';
                    $photo = is_string($photo) && preg_match('~^(?:/(?!/)|https?://)~i', $photo) ? $photo : '';
                @endphp
                <article>
                    <div class="flex aspect-[.88] flex-col items-center justify-center overflow-hidden rounded-t-[14px] border-b-[5px]"
                        style="background:color-mix(in srgb,{{ $memberColor }} 7%,#f4f5f7);border-color:{{ $memberColor }}">
                        @if ($photo)
                            <img src="{{ $photo }}" alt="{{ $member['name'] ?? '' }}" class="h-full w-full object-cover" loading="lazy">
                        @else
                            <svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#b9bec4" stroke-width="1.5">
                                <rect x="4" y="3" width="16" height="18" rx="2" />
                                <circle cx="12" cy="9" r="3" />
                                <path d="M7 19c0-6 10-6 10 0" />
                            </svg>
                            <span class="mt-3 text-[10px] tracking-[2px] text-[#9aa0a7]">PORTRAIT</span>
                        @endif
                    </div>
                    <h3 class="mt-6 text-lg font-bold">{{ $member['name'] ?? '' }}</h3>
                    <p class="mt-1 text-sm leading-6 text-muted">{{ $member['role'] ?? '' }}</p>
                    @if (!empty($member['bio']))
                        <p class="mt-3 text-sm leading-6 text-muted">{{ $member['bio'] }}</p>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
@endif
