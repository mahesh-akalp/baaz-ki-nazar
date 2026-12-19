@extends('layouts.portal')

@php
    $subCategory = $subCategory ?? null;
    $pageName = $subCategory ? $subCategory->name.' - '.$category->display_name : $category->display_name;
    $divisions = $category->subCategories->where('is_active', true);
@endphp

@section('title', $pageName.' | Baaz ki Nazar')
@section('description', $subCategory
    ? 'Latest news from '.$subCategory->name.', '.$category->display_name.' on Baaz ki Nazar.'
    : 'Read the latest '.$category->display_name.' news, reports, updates and in-depth analysis on Baaz ki Nazar.')

@push('head')
<style>
    .category-header-wrap {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 28px 24px;
        margin-bottom: 20px;
        box-shadow: var(--shadow-sm);
    }
    .division-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 28px;
    }
    .division-chip {
        display: inline-flex;
        align-items: center;
        padding: 6px 14px;
        border-radius: 9999px;
        font-size: 12.5px;
        font-weight: 700;
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        color: var(--text-main);
        transition: all 0.15s ease;
    }
    .division-chip:hover {
        border-color: var(--brand-color);
        color: var(--brand-color);
    }
    .division-chip.active {
        background: var(--brand-color);
        border-color: var(--brand-color);
        color: #ffffff;
    }
    @media (max-width: 640px) {
        .category-header-wrap {
            padding: 18px 16px;
            margin-bottom: 16px;
        }
        .division-chips {
            flex-wrap: nowrap;
            overflow-x: auto;
            scrollbar-width: none;
            margin-bottom: 20px;
        }
        .division-chips::-webkit-scrollbar { display: none; }
        .division-chip { white-space: nowrap; flex-shrink: 0; }
    }
</style>
@endpush

@section('content')

    <!-- Breadcrumb -->
    <nav style="display:flex; align-items:center; flex-wrap:wrap; gap:8px; font-size:12px; color:var(--text-muted); margin-bottom:16px;">
        <a href="{{ route('home') }}" style="color:var(--text-muted);">{{ \App\Helpers\PortalLang::t('nav_home') }}</a>
        <span>/</span>
        @if($subCategory)
            <a href="{{ route('category.show', $category->slug) }}" style="color:var(--text-muted); text-transform:uppercase;">{{ $category->display_name }}</a>
            <span>/</span>
            <span style="color:var(--brand-color); font-weight:700; text-transform:uppercase;">{{ $subCategory->name }}</span>
        @else
            <span style="color:var(--brand-color); font-weight:700; text-transform:uppercase;">{{ $category->display_name }}</span>
        @endif
    </nav>

    <!-- Category Header -->
    <div class="category-header-wrap">
        <div class="kicker" style="margin-bottom:6px;">{{ $subCategory ? $category->display_name : \App\Helpers\PortalLang::t('footer_categories') }}</div>
        <h1 style="font-family:'Playfair Display', Georgia, serif; font-size:clamp(22px, 5.5vw, 38px); font-weight:800; color:var(--text-main); margin-bottom:8px;">
            {{ $subCategory ? $subCategory->name : $category->display_name }}
        </h1>
        <p style="color:var(--text-muted); max-width:700px; font-size:14px; line-height:1.55;">
            @if($subCategory)
                {{ $subCategory->meta_description ?: 'Latest news and ground reports from '.$subCategory->name.', '.$category->display_name.'.' }}
            @else
                {{ $category->meta_description ?: 'Comprehensive ground reporting, updates, and analysis on '.$category->display_name.' from our editorial desk.' }}
            @endif
        </p>
    </div>

    <!-- Division chips (only for categories that have divisions) -->
    @if($divisions->isNotEmpty())
        <div class="division-chips" aria-label="{{ $category->display_name }}">
            <a href="{{ route('category.show', $category->slug) }}" class="division-chip {{ $subCategory ? '' : 'active' }}">
                {{ \App\Helpers\PortalLang::t($category->display_name) }}
            </a>
            @foreach($divisions as $div)
                <a href="{{ route('category.show', $category->slug) }}?sub={{ $div->slug }}" class="division-chip {{ $subCategory && $subCategory->id === $div->id ? 'active' : '' }}">
                    {{ $div->name }}
                </a>
            @endforeach
        </div>
    @endif

    @if($category->banner && !$subCategory)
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