@extends('layouts.portal')

@section('title', ($category->display_name.' | '.\App\Helpers\PortalLang::t('nav_home')).' | Adivasi Samachar')
@section('description', 'Read the latest '.$category->display_name.' news, reports, updates and in-depth analysis on Adivasi Samachar.')

@push('head')
<style>
    .category-header-wrap {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 28px 24px;
        margin-bottom: 28px;
        box-shadow: var(--shadow-sm);
    }
    @media (max-width: 640px) {
        .category-header-wrap {
            padding: 18px 16px;
            margin-bottom: 20px;
        }
    }
</style>
@endpush

@section('content')

    <!-- Breadcrumb -->
    <nav style="display:flex; align-items:center; gap:8px; font-size:12px; color:var(--text-muted); margin-bottom:16px;">
        <a href="{{ route('home') }}" style="color:var(--text-muted);">{{ \App\Helpers\PortalLang::t('nav_home') }}</a>
        <span>/</span>
        <span style="color:var(--brand-color); font-weight:700; text-transform:uppercase;">{{ $category->display_name }}</span>
    </nav>

    <!-- Category Header -->
    <div class="category-header-wrap">
        <div class="kicker" style="margin-bottom:6px;">{{ \App\Helpers\PortalLang::t('footer_categories') }}</div>
        <h1 style="font-family:'Playfair Display', Georgia, serif; font-size:clamp(22px, 5.5vw, 38px); font-weight:800; color:var(--text-main); margin-bottom:8px;">
            {{ $category->display_name }}
        </h1>
        <p style="color:var(--text-muted); max-width:700px; font-size:14px; line-height:1.55;">
            {{ $category->meta_description ?: 'Comprehensive ground reporting, updates, and analysis on '.$category->display_name.' from our editorial desk.' }}
        </p>
    </div>

    @if($category->banner)
        <div style="border-radius:var(--radius-md); overflow:hidden; margin-bottom:28px; aspect-ratio:21/9; max-height:300px; background:#e2e8f0;">
            <img class="hero-image" src="{{ $category->banner }}" alt="{{ $category->display_name }}" style="width:100%; height:100%; object-fit:cover;">
        </div>
    @endif

    <!-- News Grid -->
    <div class="news-grid">
        @forelse($news as $item)
            <article class="news-card">
                <a href="{{ route('news.show', $item->slug) }}" class="news-card-img-wrap">
                    <img src="{{ $item->thumbnail ?: $item->featured_image ?: 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=600&auto=format&fit=crop&q=80' }}" alt="{{ $item->title }}">
                </a>
                <div class="news-card-body">
                    <div class="kicker">
                        <span>{{ $item->publish_date?->format('d M Y') }}</span>
                    </div>
                    <h3><a href="{{ route('news.show', $item->slug) }}">{{ $item->title }}</a></h3>
                    <p>{{ \Illuminate\Support\Str::limit($item->short_description, 130) }}</p>
                </div>
            </article>
        @empty
            <div class="empty-state" style="grid-column: 1 / -1;">
                <p style="font-weight:600; font-size:16px; margin-bottom:6px;">{{ \App\Helpers\PortalLang::t('no_articles_found') }}</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div style="margin-top:36px; display:flex; justify-content:center;">
        {{ $news->links() }}
    </div>

@endsection