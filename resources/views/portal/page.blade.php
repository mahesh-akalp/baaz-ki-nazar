@extends('layouts.portal')

@section('title', $page->title.' | Adivasi Samachar')

@section('content')
    <article style="max-width:900px;margin:auto;background:var(--card-bg);padding:clamp(20px,5vw,48px);border:1px solid #dce2e5">
        <h1>{{ $page->title }}</h1>
        <div style="font:16px/1.8 Arial,sans-serif;white-space:pre-wrap">{{ $page->content }}</div>
    </article>
@endsection