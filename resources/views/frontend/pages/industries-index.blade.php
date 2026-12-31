@extends('frontend.layouts.app')
@section('content')
<section class="section container">
    <p class="eyebrow py-3"><span></span>INDUSTRIES</p>
    <h1 class="text-4xl font-bold">Industries we serve</h1>
    <p class="section-intro">Specialised expertise. Integrated solutions.

GAGE delivers integrated security, fire safety, professional training and technology solutions tailored to the unique requirements of each industry.

From luxury resorts and private islands to financial institutions, industrial facilities and critical infrastructure, we help organisations protect their people, assets and operations across the Maldives.</p>
    <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($navigationIndustries as $industry)
            <article class="flex flex-col overflow-hidden rounded-[16px] border border-[#dfe2e7]">
                @if($industry->image_path)
                    <img src="{{ Storage::disk('public')->url($industry->image_path) }}" alt="{{ $industry->title }}" class="aspect-video w-full object-cover" loading="lazy">
                @endif
                <div class="flex flex-1 flex-col p-7">
                    <h2 class="!mt-0 !text-xl">{{ $industry->title }}</h2>
                    <a class="mt-auto pt-6 text-sm font-bold" href="{{ $industry->detailPath() }}" aria-label="Explore industry: {{ $industry->title }}">Explore industry <span aria-hidden="true">→</span></a>
                </div>
            </article>
        @empty
            <p>Industries will be available soon.</p>
        @endforelse
    </div>
</section>
@endsection
