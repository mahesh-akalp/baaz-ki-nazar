@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <header class="admin-top"><h1>Editorial dashboard</h1><div class="admin-top-actions"><span>{{ now()->format('d M Y') }}</span></div></header>
    <section class="metric-grid">
        <div class="metric">All stories<strong>{{ $newsCount }}</strong></div>
        <div class="metric">Published<strong>{{ $publishedCount }}</strong></div>
        <div class="metric">Drafts<strong>{{ $draftCount }}</strong></div>
        <div class="metric">Comments pending<strong>{{ $commentsCount }}</strong></div>
    </section>
    <section class="panel"><h2>Newsroom</h2><p>Use the navigation to publish and manage stories, categories, contributors, media, and site settings.</p>@if(\App\Support\AdminAccess::canOpen(auth()->user(), 'news'))<a class="admin-button" href="{{ route('admin.resources.index', 'news') }}">Open news desk</a>@endif</section>
@endsection