<section class="section bg-[#eff0fc]">
    <div class="container">
        <p class="eyebrow text-[#2430ce]"><span></span>{{ $eyebrow ?? 'NEWS' }}</p>
        <div class="flex flex-wrap items-end justify-between gap-5">
            <h2>{{ $heading ?? 'Latest updates.' }}</h2>
            @if ($articles->isNotEmpty())
                <a href="{{ route('frontend.news', ['category' => $categorySlug]) }}" class="text-sm font-bold text-[#2430ce]">View all news →</a>
            @endif
        </div>
        <div class="mt-10 grid gap-7 md:grid-cols-3">
            @forelse ($articles as $article)
                <article>
                    <a class="block w-full overflow-hidden rounded-[14px]"
                        href="{{ route('frontend.news.show', $article->slug) }}" aria-label="{{ $article->title }}">
                        @if ($article->featured_image_id)
                            <img decoding="async" alt="{{ $article->title }}"
                                class="aspect-[1.63] w-full object-cover transition-transform duration-500 hover:scale-105"
                                loading="lazy" src="{{ route('frontend.news.image', [$article->slug, 'featured']) }}">
                        @else
                            <div class="public-news-image public-news-placeholder" aria-hidden="true">GAGE NEWS</div>
                        @endif
                    </a>
                    <p class="mt-6 text-[10px] font-bold tracking-wider">● {{ $article->category->name }} · <time
                            datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->format('d F Y') }}</time>
                    </p>
                    <h3 class="mt-3 text-xl font-bold leading-[1.4]"><a
                            href="{{ route('frontend.news.show', $article->slug) }}">{{ $article->title }}</a></h3>
                    <p class="mt-3 text-sm leading-[1.65] text-muted">{{ mb_substr($article->excerpt ?? '', 0, 300) }}{{ mb_strlen($article->excerpt ?? '') > 300 ? '…' : '' }}</p>
                    <a class="mt-6 inline-flex items-center gap-2 text-sm font-bold"
                        href="{{ route('frontend.news.show', $article->slug) }}">Read more →</a>
                </article>
            @empty
                <p class="text-muted">News and updates will be available soon.</p>
            @endforelse
        </div>
    </div>
</section>
