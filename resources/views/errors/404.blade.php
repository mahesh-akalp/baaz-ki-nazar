@extends('layouts.portal')

@section('title', 'Page not found | Adivasi Samachar')

@section('content')
    <section class="empty-state" style="max-width:720px;margin:50px auto;text-align:center;padding:48px 24px">
        <p class="kicker">404</p>
        <h1>Page not found</h1>
        <p>The page may have moved or is no longer available.</p>
        <a class="button" href="{{ route('home') }}">Return to the homepage</a>
    </section>
@endsection