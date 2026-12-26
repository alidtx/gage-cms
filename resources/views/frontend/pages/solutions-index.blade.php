@extends('frontend.layouts.app')
@section('content')
<section class="section container">
    <p class="eyebrow"><span></span>INDUSTRIES</p>
    <h1 class="text-4xl font-bold">Protection for every kind of property.</h1>
    <p class="section-intro">Explore security, fire safety, training and technology for your sector.</p>
    <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($solutions as $solution)
            <article class="flex flex-col overflow-hidden rounded-[16px] border border-[#dfe2e7]">
                @if($solution->image_path)<img src="{{ Storage::disk('public')->url($solution->image_path) }}" alt="{{ $solution->title }}" class="aspect-video w-full object-cover" loading="lazy">@endif
                <div class="flex flex-1 flex-col p-7"><h2 class="!mt-0 !text-xl">{{ $solution->title }}</h2><p class="mt-3 text-sm leading-6 text-muted">{{ $solution->short_description }}</p><a class="mt-auto pt-6 text-sm font-bold" href="{{ $solution->detailPath() }}">Explore industry <span aria-hidden="true">→</span></a></div>
            </article>
        @empty
            <p>Industries will be listed here soon.</p>
        @endforelse
    </div>
</section>
@endsection
