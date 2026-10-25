@extends('frontend.layouts.app', ['pageSeo' => ['title' => 'Page Not Found | GAGE']])
@section('content')
<section class="bg-[#f4f5f7] py-[120px] text-center">
<div class="container">
<p class="text-[120px] font-extrabold leading-none tracking-[-7px] sm:text-[180px]">404</p>
<h1 class="mt-10 text-[36px] font-extrabold leading-tight tracking-[-1px] sm:text-[48px]">Page not found.</h1>
<p class="mt-4 text-lg leading-8 text-muted">The page you’re looking for may have moved or no longer exists.</p>
<div class="mt-9 flex flex-wrap justify-center gap-3">
<a href="{{ route('frontend.home') }}" class="button bg-black text-white">Back to home<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
<path d="M5 12h14m-6-6 6 6-6 6"/>
</svg>
</a>
<a href="{{ route('contact.create') }}" class="button !border-black bg-white text-black">Contact us</a>
</div>
</div>
</section>
<section class="container py-[100px] text-center">
<h2 class="!mt-0 !text-xs !tracking-[1.5px] text-muted">OR EXPLORE OUR COMPANIES</h2>
<div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
<a href="{{ route('frontend.gage-security') }}" aria-label="Explore GAGE Security" class="flex min-h-[220px] flex-col items-center justify-center rounded-[16px] px-8 py-7 text-white" style="background:#000000">
<img src="{{ asset('assets/security-hero-logo.png') }}" alt="GAGE Security" class="h-[130px] w-[150px] object-contain">
<span class="mt-6 inline-flex items-center gap-2 text-base font-bold">Explore<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
<path d="M5 12h14m-6-6 6 6-6 6"/>
</svg>
</span>
</a>
<a href="{{ route('frontend.gage-fire-safety') }}" aria-label="Explore GAGE Fire Safety" class="flex min-h-[220px] flex-col items-center justify-center rounded-[16px] px-8 py-7 text-white" style="background:#c61026">
<img src="{{ asset('assets/fire-hero-logo.png') }}" alt="GAGE Fire Safety" class="h-[130px] w-[150px] object-contain">
<span class="mt-6 inline-flex items-center gap-2 text-base font-bold">Explore<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
<path d="M5 12h14m-6-6 6 6-6 6"/>
</svg>
</span>
</a>
<a href="{{ route('frontend.gage-training-instruction') }}" aria-label="Explore GAGE Training Institute" class="flex min-h-[220px] flex-col items-center justify-center rounded-[16px] px-8 py-7 text-white" style="background:#2430ce">
<img src="{{ asset('assets/training-hero-logo.png') }}" alt="GAGE Training Institute" class="h-[130px] w-[150px] object-contain">
<span class="mt-6 inline-flex items-center gap-2 text-base font-bold">Explore<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
<path d="M5 12h14m-6-6 6 6-6 6"/>
</svg>
</span>
</a>
<a href="{{ route('frontend.gage-technology') }}" aria-label="Explore GAGE Technology" class="flex min-h-[220px] flex-col items-center justify-center rounded-[16px] px-8 py-7 text-white" style="background:#197379">
<img src="{{ asset('assets/technology-hero-logo.png') }}" alt="GAGE Technology" class="h-[130px] w-[150px] object-contain">
<span class="mt-6 inline-flex items-center gap-2 text-base font-bold">Explore<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
<path d="M5 12h14m-6-6 6 6-6 6"/>
</svg>
</span>
</a>
</div>
<nav aria-label="More pages" class="mt-10 flex flex-wrap justify-center gap-8 text-base font-bold">
<a href="{{ route('frontend.gage-project-client') }}">Projects &amp; Clients</a>
<a href="{{ route('frontend.news') }}">News</a>
<a href="mailto:info@gage.com.mv?subject=Careers%20at%20GAGE">Careers</a>
</nav>
<a href="tel:+9603304055" class="mt-10 inline-flex items-center justify-center gap-3 text-base font-bold">
<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0 text-muted" aria-hidden="true">
<path d="M5 3h4l2 5-3 2a15 15 0 0 0 6 6l2-3 5 2v4a2 2 0 0 1-2 2A18 18 0 0 1 3 5a2 2 0 0 1 2-2Z"/>
</svg>Need urgent help? Call +960 330 4055</a>
</section>
@endsection
