@extends('admin.layouts.app')

@section('title', 'No access yet')

@section('content')
    <header class="admin-top"><h1>No access yet</h1></header>
    <section class="panel"><h2>You are signed in</h2><p>Your account has no admin pages yet. Please ask an administrator to give you a role.</p><a class="admin-button" href="{{ route('home') }}">View news site</a></section>
@endsection
