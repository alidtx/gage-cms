@include('frontend.components.topbar', [
    'email' => $topbarEmail,
    'phone' => $topbarPhone,
])
    <header class="site-header sticky top-0 z-40 bg-white">
        <div class="container flex h-[100px] items-center justify-between gap-8">
            <a href="{{ route('frontend.home') }}" aria-label="GAGE home">
                <img width="270" height="62" decoding="async" class="w-[270px] max-w-[42vw]" alt="GAGE — Experts in Safety &amp; Security"
                    src="{{ asset('assets/GAGE Main Horizontal.png') }}">
            </a>
            <button class="mobile-menu-toggle" type="button" aria-expanded="false" aria-controls="main-navigation" aria-label="Open navigation">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" /></svg>
                <span>Menu</span>
            </button>
            @include('frontend.partials.navbar')
        </div>
    </header>
