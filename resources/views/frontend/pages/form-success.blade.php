@extends('frontend.layouts.app')
@section('content')
<section class="bg-[#f4f5f7] pb-20 pt-24 text-center">
<div class="container">
<div class="mx-auto flex h-32 w-32 items-center justify-center rounded-full bg-[#e5e5e5]" aria-hidden="true">
<span class="flex h-[88px] w-[88px] items-center justify-center rounded-full bg-black text-white">
<svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
<path d="m5 12 4 4L19 6"/>
</svg>
</span>
</div>
<h1 class="mt-12 text-[32px] font-extrabold leading-tight tracking-[-1px] sm:text-[44px]">Thank you — your enquiry has been sent.</h1>
<p class="mx-auto mt-5 max-w-[850px] text-lg leading-[1.7] text-muted">We’ve received your message and passed it to the right GAGE team. A specialist will contact you soon using the details you provided.</p>
<dl class="mx-auto mt-10 max-w-[630px] rounded-[16px] border border-[#dfe2e7] bg-white px-7 py-5 text-left text-sm">
<div class="flex flex-col justify-between gap-2 border-b border-[#dfe2e7] py-4 last:border-0 sm:flex-row sm:gap-6">
<dt class="shrink-0 text-muted">Enquiry reference</dt>
<dd class="break-words font-bold sm:text-right">{{ $confirmation['reference'] }}</dd>
</div>
<div class="flex flex-col justify-between gap-2 border-b border-[#dfe2e7] py-4 last:border-0 sm:flex-row sm:gap-6">
<dt class="shrink-0 text-muted">Company</dt>
<dd class="break-words font-bold sm:text-right">
<span class="mr-2 inline-block h-2 w-2 rounded-full bg-black" aria-hidden="true">
</span>{{ $confirmation['company'] }}</dd>
</div>
<div class="flex flex-col justify-between gap-2 border-b border-[#dfe2e7] py-4 last:border-0 sm:flex-row sm:gap-6">
<dt class="shrink-0 text-muted">Service</dt>
<dd class="break-words font-bold sm:text-right">{{ $confirmation['service'] }}</dd>
</div>
<div class="flex flex-col justify-between gap-2 border-b border-[#dfe2e7] py-4 last:border-0 sm:flex-row sm:gap-6">
<dt class="shrink-0 text-muted">Contact email</dt>
<dd class="break-words font-bold sm:text-right">{{ $confirmation['email'] }}</dd>
</div>
</dl>
</div>
</section>
<section class="container py-[100px]">
<h2 class="!mt-0 !text-[28px] !tracking-[-.5px] text-center">What happens next</h2>
<ol class="success-process mt-10 grid gap-10 text-center md:grid-cols-3">
<li class="relative">
<span class="relative z-10 inline-flex h-14 w-14 items-center justify-center rounded-full bg-black text-base font-bold text-white">01</span>
<h3 class="mt-7 text-xl font-bold">We review your enquiry</h3>
<p class="mt-3 text-base leading-7 text-muted">Your request goes straight to the GAGE company you selected.</p>
</li>
<li class="relative">
<span class="relative z-10 inline-flex h-14 w-14 items-center justify-center rounded-full bg-black text-base font-bold text-white">02</span>
<h3 class="mt-7 text-xl font-bold">A specialist contacts you</h3>
<p class="mt-3 text-base leading-7 text-muted">We’ll call or email to understand your property and needs.</p>
</li>
<li class="relative">
<span class="relative z-10 inline-flex h-14 w-14 items-center justify-center rounded-full bg-black text-base font-bold text-white">03</span>
<h3 class="mt-7 text-xl font-bold">You receive a proposal</h3>
<p class="mt-3 text-base leading-7 text-muted">A clear recommendation and quote, tailored to you.</p>
</li>
</ol>
<div class="mt-16 flex flex-wrap justify-center gap-3">
<a href="{{ route('frontend.home') }}" class="button bg-black text-white">Back to home<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
<path d="M5 12h14m-6-6 6 6-6 6"/>
</svg>
</a>
<a href="{{ route('frontend.home') }}#companies" class="button !border-black bg-white text-black">Explore our companies</a>
</div>
<div class="mt-12 text-center">
<a href="tel:+9603304055" class="inline-flex items-center justify-center gap-3 text-sm font-bold">
<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0 text-muted" aria-hidden="true">
<path d="M5 3h4l2 5-3 2a15 15 0 0 0 6 6l2-3 5 2v4a2 2 0 0 1-2 2A18 18 0 0 1 3 5a2 2 0 0 1 2-2Z"/>
</svg>Need urgent help? Call +960 330 4055</a>
</div>
</section>
@endsection
