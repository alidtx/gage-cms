<div class="bg-black text-white">
    <div class="topbar-content container flex min-h-10 items-center justify-between gap-4 text-[12px] font-semibold">
        <div class="flex items-center gap-6">
            <a class="flex items-center gap-2" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">
                <i class="fa-solid fa-phone" aria-hidden="true"></i> {{ $phone }}
            </a>
            <a href="mailto:{{ $email }}" class="hidden items-center gap-2 sm:flex">
                <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-mail">
                    <rect width="20" height="16" x="2" y="4" rx="2">
                    </rect>
                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7">
                    </path>
                </svg>{{ $email }}</a>
        </div>
        @if (request()->routeIs('frontend.gage-security'))
            @include('frontend.components.weather-forecast')
        @endif
        <a href="https://shop.gage.com.mv" target="_blank" rel="noreferrer" class="flex items-center gap-1">
            <span class="hidden md:inline">Shop at gage store</span>
        </a>
    </div>
</div>
