@extends('site.layout')

@push('head')
<style>
    .editors-choice {
        margin-bottom: 18px;
        padding-bottom: 16px;
        border-bottom: 1px solid var(--hairline, #d8d7cf);
    }
    .feed-block--phone .editors-choice {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: none;
    }
    .editors-choice__title {
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: var(--green-logo, #425e40);
        margin: 0 0 10px;
    }
    .ec-card {
        margin: 0;
        padding: 0;
        background: transparent;
    }
    .ec-card__link {
        display: block;
        text-decoration: none;
        color: inherit;
        margin: 0;
        padding: 0;
    }
    .ec-card__media {
        width: 100%;
        border-radius: 10px;
        overflow: hidden;
        margin: 0 0 10px;
    }
    .ec-card__media img {
        width: 100%;
        height: auto;
        display: block;
    }
    .ec-card__title {
        margin: 0 0 6px;
        padding: 0;
        font-size: 16px;
        font-weight: 700;
        line-height: 1.3;
        color: var(--ink, #16181d);
    }
    .ec-card__link:hover .ec-card__title {
        color: var(--green-dark, #2f553c);
    }
    .ec-card__lead {
        margin: 0 0 8px;
        padding: 0;
        font-size: 13.5px;
        line-height: 1.45;
        color: var(--ink-muted, #5f6672);
    }
    .ec-card__meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        column-gap: 8px;
        row-gap: 2px;
        margin: 0;
        padding: 0;
        font-size: 12.5px;
        line-height: 1.3;
    }
    .ec-card__cat {
        font-weight: 600;
        color: var(--green-accent, #00a658);
    }
    .ec-card__date {
        color: var(--ink-muted, #5f6672);
    }
</style>
@endpush

@section('ticker')
    @include('site.partials.ticker', ['quotes' => $quotes])
@endsection

@section('content')
    <div class="columns">

        {{-- Left: paid special projects. Smaller images than the centre. --}}
        <aside class="columns__side columns__side--left">
            @if ($specialProjects->isNotEmpty())
                @include('site.partials.column-title', [
                    'title' => 'Арнайы жобалар',
                    'slug' => config('naryk.columns.special_projects'),
                ])
                <div class="aside-list">
                    @foreach ($specialProjects as $post)
                        @include('site.partials.aside-card', ['post' => $post, 'withImage' => true])
                    @endforeach
                </div>
            @endif
        </aside>

        {{-- Centre: the only column that scrolls. --}}
        <div class="columns__main">
            <div class="feed" id="feed">
                @include('site.partials.feed-slice', [
                    'editorsChoice' => $editorsChoice,
                    'expertOpinions' => $expertOpinions,
                    'specialProjects' => $specialProjects,
                ])
            </div>

            @if ($feed->hasMorePages())
                <button class="load-more" type="button" id="load-more">Тағы да</button>
            @endif
        </div>

        {{-- Right: Editor's Choice above Expert Opinions. --}}
        <aside class="columns__side columns__side--right">
            @if ($editorsChoice)
                <div class="editors-choice">
                    <div class="editors-choice__title">Редакция таңдауы</div>
                    @include('site.partials.editors-choice-card', ['post' => $editorsChoice])
                </div>
            @endif

            @if ($expertOpinions->isNotEmpty())
                @include('site.partials.column-title', [
                    'title' => 'Мамандар пікірі',
                    'slug' => config('naryk.columns.expert_opinions'),
                ])
                <div class="aside-list">
                    @foreach ($expertOpinions as $post)
                        @include('site.partials.aside-card', ['post' => $post, 'withImage' => false])
                    @endforeach
                </div>
            @endif
        </aside>

    </div>
@endsection
