@extends('layouts.portal')

@section('title', 'Video News | Adivasi Samachar')

@section('content')
    <div class="section-head"><h1>Video news</h1></div>
    <div class="news-grid">
        @forelse($news as $item)
            <article class="news-card">
                <a href="{{ route('news.show', $item->slug) }}"><img src="{{ $item->thumbnail ?: $item->featured_image ?: '' }}" alt="{{ $item->title }}"></a>
                <div class="news-card-body"><div class="kicker">{{ $item->category?->name }}</div><h3><a class="text-link" href="{{ route('news.show', $item->slug) }}">{{ $item->title }}</a></h3><p>{{ \Illuminate\Support\Str::limit($item->short_description, 120) }}</p>@if($item->video_url)<a class="text-link" href="{{ $item->video_url }}" rel="noopener noreferrer">Watch video</a>@elseif($item->youtube_embed_code)<span class="muted">Video available in the article</span>@endif</div>
            </article>
        @empty
            <div class="empty-state">No video stories published yet.</div>
        @endforelse
    </div>
    <div style="margin-top:24px">{{ $news->links() }}</div>
@endsection