@extends('frontend.layouts.app')
@section('content')
<section class="section container">
    <p class="eyebrow"><span></span>SOLUTIONS</p>
    <h1 class="text-4xl font-bold">Protection for every kind of property.</h1>
    <p class="section-intro">Explore security, fire safety, training and technology for your sector.</p>
    <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($solutions as $solution)
            <article class="flex flex-col overflow-hidden rounded-[16px] border border-[#dfe2e7]">
                @if(str_ends_with($solution->image_path ?? '', '.svg'))
                    <div class="px-7 pt-7"><span class="icon-box"><img src="{{ Storage::disk('public')->url($solution->image_path) }}" alt="" width="32" height="32" loading="lazy"></span></div>
                @elseif($solution->image_path)
                    <img src="{{ Storage::disk('public')->url($solution->image_path) }}" alt="{{ $solution->title }}" class="aspect-video w-full object-cover" loading="lazy">
                @endif
                <div class="flex flex-1 flex-col p-7"><h2 class="!mt-0 !text-xl">{{ $solution->title }}</h2><p class="mt-3 text-sm leading-6 text-muted">{{ $solution->short_description }}</p><a class="mt-auto pt-6 text-sm font-bold" href="{{ $solution->detailPath() }}">Explore solution <span aria-hidden="true">→</span></a></div>
            </article>
        @empty
            <p>Solutions will be available soon.</p>
        @endforelse
    </div>
</section>
@endsection
