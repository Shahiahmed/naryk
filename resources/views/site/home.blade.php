@extends('site.layout')

@push('head')
<style>
    .editors-choice {
        margin-bottom: 18px;
    }
    .feed-block--phone .editors-choice {
        margin-bottom: 0 !important;
    }
    .editors-choice__title {
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: var(--green-logo, #425e40);
        margin: 0 0 10px;
    }
    .editors-choice .card {
        margin-bottom: 0 !important;
        padding-bottom: 0 !important;
        overflow: hidden;
    }
    .editors-choice .card__body {
        padding: 10px 0 0 !important;
    }
    .editors-choice .card__title {
        font-size: 15.5px !important;
        line-height: 1.3 !important;
    }
    .editors-choice .card__lead {
        font-size: 13.5px !important;
        line-height: 1.45 !important;
    }
    .editors-choice [class*="meta"],
    .editors-choice .meta,
    .editors-choice [class*="foot"] {
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: center !important;
        white-space: normal !important;
        column-gap: 8px !important;
        row-gap: 2px !important;
        font-size: 12px !important;
        max-width: 100% !important;
        margin-bottom: 0 !important;
        padding-bottom: 0 !important;
    }
    .editors-choice [class*="meta"] > *,
    .editors-choice .meta > *,
    .editors-choice [class*="foot"] > * {
        white-space: normal !important;
        overflow: visible !important;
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
                    @include('site.partials.card', ['post' => $editorsChoice])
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
