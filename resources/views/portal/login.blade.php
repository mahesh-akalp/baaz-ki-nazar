@extends('layouts.portal')

@section('title', 'Staff Login | Adivasi Samachar')

@section('content')
    <div style="max-width: 440px; margin: 40px auto; background: var(--card-bg); border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 36px 30px; box-shadow: var(--shadow-md);">
        <div style="text-align: center; margin-bottom: 28px;">
            <div style="font-family:'Playfair Display', serif; font-size:24px; font-weight:900; color:var(--brand-color); text-transform:uppercase;">
                Adivasi Samachar
            </div>
            <h2 style="font-size: 20px; font-weight: 800; color: var(--text-main); margin-top: 6px;">
                Editorial & Staff Login
            </h2>
            <p style="font-size: 13px; color: var(--text-muted); margin-top: 4px;">
                Sign in to access newsroom CMS and editorial management.
            </p>
        </div>

        @if(session('status'))
            <div style="background:#ecfdf5; border:1px solid #10b981; color:#065f46; padding:12px 16px; border-radius:6px; margin-bottom:20px; font-size:13.5px;">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background:#fef2f2; border:1px solid #ef4444; color:#991b1b; padding:12px 16px; border-radius:6px; margin-bottom:20px; font-size:13.5px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="post" action="{{ route('login.submit') }}" style="display: flex; flex-direction: column; gap: 16px;">
            @csrf
            <div>
                <label style="display:block; font-size:12.5px; font-weight:700; color:var(--text-main); margin-bottom:6px;">Staff Email Address</label>
                <input required type="email" name="email" value="{{ old('email') }}" autocomplete="username" placeholder="editor@aadivasisamachar.com" style="width:100%; padding:10px 14px; border:1px solid var(--border-color); border-radius:6px; font-size:14px; background:var(--bg-color); color:var(--text-main);">
            </div>

            <div>
                <label style="display:block; font-size:12.5px; font-weight:700; color:var(--text-main); margin-bottom:6px;">Password</label>
                <input required type="password" name="password" autocomplete="current-password" placeholder="••••••••" style="width:100%; padding:10px 14px; border:1px solid var(--border-color); border-radius:6px; font-size:14px; background:var(--bg-color); color:var(--text-main);">
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; font-size:13px; color:var(--text-muted);">
                <label style="display:flex; align-items:center; gap:6px; cursor:pointer;">
                    <input type="checkbox" name="remember" value="1"> Remember me
                </label>
            </div>

            <button type="submit" style="background:var(--brand-color); color:#070D0B; border:none; padding:12px; border-radius:6px; font-weight:800; font-size:14px; cursor:pointer; margin-top:8px;">
                Sign In to CMS
            </button>
        </form>
    </div>
@endsection