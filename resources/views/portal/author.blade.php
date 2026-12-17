@extends('layouts.portal')

@section('title', $author->name.' | Adivasi Samachar')

@section('content')
    <section style="display:flex;align-items:center;gap:20px;background:var(--card-bg);border:1px solid var(--border-color);padding:24px;margin-bottom:24px">
        @if($author->profile_photo)<img src="{{ $author->profile_photo }}" alt="{{ $author->name }}" style="width:96px;height:96px;object-fit:cover;border-radius:50%">@endif
        <div><p class="kicker">{{ $author->designation }}</p><h1 style="margin:4px 0">{{ $author->name }}</h1><p class="muted">{{ $author->biography }}</p></div>
    </section>
    <div class="section-head"><h2>Stories by {{ $author->name }}</h2></div>
    <div class="news-grid">
        @forelse($news as $item)
            <article class="news-card"><a href="{{ route('news.show', $item->slug) }}"><img src="{{ $item->thumbnail ?: $item->featured_image ?: '' }}" alt="{{ $item->title }}"></a><div class="news-card-body"><div class="kicker">{{ $item->category?->name }}</div><h3><a class="text-link" href="{{ route('news.show', $item->slug) }}">{{ $item->title }}</a></h3></div></article>
        @empty
            <div class="empty-state">No published stories by this author yet.</div>
        @endforelse
    </div>
    <div style="margin-top:24px">{{ $news->links() }}</div>
@endsection