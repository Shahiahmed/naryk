@php
    $categoryName = $post->categories->first()?->term?->name;
    $lead = $post->lead();
    $date = $post->created_at?->format('d.m.Y');
@endphp

<article class="ec-card">
    <a class="ec-card__link" href="{{ $post->url() }}">
        @if ($post->hasImage())
            <div class="ec-card__media">
                <img src="{{ $post->imageUrl() }}" alt="{{ $post->post_title }}" loading="lazy">
            </div>
        @endif

        <h3 class="ec-card__title">{{ $post->post_title }}</h3>

        @if ($lead)
            <p class="ec-card__lead">{{ $lead }}</p>
        @endif

        @if ($categoryName || $date)
            <div class="ec-card__meta">
                @if ($categoryName)
                    <span class="ec-card__cat">{{ $categoryName }}</span>
                @endif
                @if ($date)
                    <time class="ec-card__date">{{ $date }}</time>
                @endif
            </div>
        @endif
    </a>
</article>
