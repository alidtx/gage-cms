@if (count($faqs ?? []))
    <div class="mt-[120px]" data-page-faq>
        <p class="eyebrow"><span></span>FAQ</p>
        <h2>{{ $heading ?? 'Questions we’re often asked.' }}</h2>
        <div class="physical-faq mt-10 border-t border-[#c9cdd3]">
            @foreach ($faqs as $faq)
                <details class="border-b border-[#c9cdd3] py-6" @if ($loop->first) open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-6 text-base font-bold">
                        {{ $faq['question'] }}
                        <span class="faq-toggle flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-[#dfe2e7] text-xl" aria-hidden="true"></span>
                    </summary>
                    <p class="mt-5 pr-10 text-sm leading-7 text-muted" style="white-space:pre-line;overflow-wrap:anywhere;">{{ $faq['answer'] }}</p>
                </details>
            @endforeach
        </div>
    </div>
@endif
