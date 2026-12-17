@extends('layouts.portal')

@section('title', \App\Helpers\PortalLang::t('search_button').' | Adivasi Samachar')

@push('head')
<style>
    .search-page-form {
        display: flex;
        gap: 10px;
        max-width: 580px;
        margin: 18px 0 24px;
    }
    .search-page-input {
        flex: 1;
        padding: 12px 16px;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-sm);
        background: var(--card-bg);
        color: var(--text-main);
        font-size: 14.5px;
        outline: none;
    }
    .search-page-input:focus {
        border-color: var(--brand-color);
        box-shadow: 0 0 0 3px var(--brand-glow);
    }
    .search-page-btn {
        padding: 12px 22px;
        background: var(--brand-color);
        color: #070D0B;
        border: none;
        border-radius: var(--radius-sm);
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        min-height: 44px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    @media (max-width: 480px) {
        .search-page-form {
            flex-direction: column;
        }
        .search-page-btn {
            justify-content: center;
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
    <div class="section-head">
        <h1 style="font-family:'Playfair Display', Georgia, serif; font-size:clamp(24px, 5vw, 36px); font-weight:800;">{{ \App\Helpers\PortalLang::t('search_button') }}</h1>
    </div>
    <form class="search-page-form" action="{{ route('search') }}" method="get">
        <input type="search" class="search-page-input" name="q" value="{{ $term }}" placeholder="{{ \App\Helpers\PortalLang::t('search_placeholder') }}" aria-label="{{ \App\Helpers\PortalLang::t('search_placeholder') }}">
        <button type="submit" class="search-page-btn">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg>
            <span>{{ \App\Helpers\PortalLang::t('search_button') }}</span>
        </button>
    </form>
    @if(strlen($term) >= 2)
        <p class="muted" style="margin-bottom:18px; font-size:13.5px; color:var(--text-muted);">{{ $news->total() }} {{ \App\Helpers\PortalLang::t('search_results_for') }} “{{ $term }}”</p>
    @endif
    <div class="news-grid">
        @forelse($news as $item)
            <article class="news-card">
                <a href="{{ route('news.show', $item->slug) }}" class="news-card-img-wrap">
                    <img src="{{ $item->thumbnail ?: $item->featured_image ?: '' }}" alt="{{ $item->title }}">
                </a>
                <div class="news-card-body">
                    <div class="kicker" style="margin-bottom:6px;">{{ $item->category?->display_name }}</div>
                    <h3><a class="text-link" href="{{ route('news.show', $item->slug) }}">{{ $item->title }}</a></h3>
                    <p>{{ \Illuminate\Support\Str::limit($item->short_description, 140) }}</p>
                </div>
            </article>
        @empty
            @if(strlen($term) >= 2)
                <div class="empty-state" style="grid-column: 1 / -1; padding:32px 16px; text-align:center;">{{ \App\Helpers\PortalLang::t('no_articles_found') }}</div>
            @endif
        @endforelse
    </div>
    <div style="margin-top:28px; display:flex; justify-content:center;">{{ $news->links() }}</div>
@endsection