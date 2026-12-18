<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Editorial CMS') | Adivasi Samachar</title>
    <style>
        *{box-sizing:border-box}body{margin:0;background:#f2f5f6;color:#1c2a33;font:14px Arial,sans-serif}.admin-shell{display:grid;grid-template-columns:245px minmax(0,1fr);min-height:100vh}.sidebar{background:#161616;color:#F8FAFC;padding:22px 14px;display:flex;flex-direction:column;gap:18px}.admin-brand{font:700 20px Georgia,serif;color:#fff;text-decoration:none;padding:8px}.admin-brand small{display:block;color:#A1A1A6;font:700 10px Arial,sans-serif;text-transform:uppercase;margin-top:5px}.admin-nav{display:grid;gap:4px}.admin-nav a,.sidebar-link{color:#A1A1A6;text-decoration:none;padding:10px 12px;border-radius:3px;font-weight:700}.admin-nav a:hover,.admin-nav a.active,.sidebar-link:hover{background:#e10600;color:#ffffff}.admin-content{padding:clamp(16px,3vw,34px);min-width:0}.admin-top{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:20px}.admin-top h1{font:700 28px Georgia,serif;margin:0}.admin-top-actions{display:flex;gap:9px;align-items:center}.admin-button{display:inline-block;background:#e10600;border:0;color:#ffffff;padding:10px 13px;border-radius:3px;text-decoration:none;font-weight:700;cursor:pointer}.admin-button:hover{background:#b80500}.admin-button.danger{background:#a5272d}.admin-button.light{background:#e4eaed;color:#243541}.panel{background:white;border:1px solid #dce3e7;padding:18px;margin:16px 0}.panel h2{margin:0 0 14px;font-size:18px}.metric-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:13px}.metric{background:#fff;border:1px solid #dce3e7;padding:18px}.metric strong{display:block;font:700 28px Georgia,serif;margin-top:8px}.form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:13px}.field{display:grid;gap:6px}.field.wide{grid-column:1/-1}.field input,.field textarea,.field select{font:inherit;width:100%;padding:10px;border:1px solid #c5d0d5;border-radius:2px}.field textarea{min-height:90px;resize:vertical}.field.check{display:flex;align-items:center;gap:8px}.data-table-wrap{overflow:auto}.data-table{width:100%;border-collapse:collapse;min-width:650px}.data-table th,.data-table td{padding:11px;border-bottom:1px solid #e0e6e9;text-align:left;vertical-align:top}.data-table th{font-size:11px;text-transform:uppercase;color:#5e707b;background:#f7f9fa}.data-table td{max-width:340px;overflow-wrap:anywhere}.inline-actions{display:flex;gap:7px;flex-wrap:wrap}.status{padding:11px 14px;background:#e5f3ec;border:1px solid #b5dec7;color:#215b39;margin-bottom:16px}.errors{padding:11px 14px;background:#fff0f0;border:1px solid #edcaca;color:#8d2525;margin-bottom:16px}.pagination{margin-top:18px}.pagination nav{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap}.pagination svg{width:16px!important;height:16px!important;max-width:16px;max-height:16px;vertical-align:middle;display:inline-block}.pagination a,.pagination span{display:inline-flex;align-items:center;justify-content:center;padding:7px 12px;background:#fff;border:1px solid #dce3e7;color:#e10600;text-decoration:none;border-radius:3px;font-weight:600}.pagination nav>div{display:flex;align-items:center;gap:6px}.sidebar-bottom{margin-top:auto;display:grid;gap:8px}.sidebar form{margin:0}.sidebar button{width:100%;text-align:left;border:0;background:transparent;cursor:pointer;font:700 14px Arial,sans-serif}@media(max-width:850px){.admin-shell{grid-template-columns:1fr}.sidebar{padding:10px}.admin-nav{display:flex;overflow:auto}.admin-nav a{white-space:nowrap}.sidebar-bottom{display:flex;justify-content:space-between}.metric-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:560px){.admin-top{align-items:flex-start;flex-direction:column}.form-grid{grid-template-columns:1fr}.field.wide{grid-column:auto}.metric-grid{grid-template-columns:1fr 1fr}}
    </style>
</head>
<body>
<div class="admin-shell">
    <aside class="sidebar">
        <a class="admin-brand" href="{{ route('admin.home') }}">ADIVASI SAMACHAR<small>Editorial CMS</small></a>
        <nav class="admin-nav" aria-label="CMS navigation">
            @if(auth()->user()->hasRole('super_admin') || auth()->user()->hasPermission('view_analytics') || auth()->user()->hasPermission('create_news'))<a href="{{ route('admin.home') }}">Dashboard</a>@endif
            @foreach(['news'=>'News','categories'=>'Categories','subcategories'=>'Subcategories','authors'=>'Authors','reporters'=>'Reporters','tags'=>'Tags','cricket'=>'Cricket','elections'=>'Elections','videos'=>'Videos','users'=>'Users','seo'=>'SEO','media'=>'Media','permissions'=>'Permissions','menus'=>'Menus','social-links'=>'Social Links','ads'=>'Ads','pages'=>'Pages','comments'=>'Comments'] as $path=>$label)
                @php($requiredPermission = match($path) { 'categories', 'subcategories', 'menus', 'social-links' => 'manage_categories', 'authors', 'reporters', 'users', 'media', 'permissions' => 'manage_users', 'tags' => 'manage_tags', 'seo', 'pages' => 'manage_seo', 'ads' => 'manage_ads', 'comments' => 'view_analytics', default => 'create_news' })
                @if(auth()->user()->hasRole('super_admin') || auth()->user()->hasPermission($requiredPermission))
                    @if($path === 'media')
                        <a class="{{ request()->is('admin/media') ? 'active' : '' }}" href="{{ route('admin.media') }}">{{ $label }}</a>
                    @elseif($path === 'permissions')
                        @if(auth()->user()->hasRole('super_admin'))<a class="{{ request()->is('admin/permissions') ? 'active' : '' }}" href="{{ route('admin.permissions') }}">{{ $label }}</a>@endif
                    @else
                        <a class="{{ request()->is('admin/'.$path) ? 'active' : '' }}" href="{{ route('admin.resources.index', $path) }}">{{ $label }}</a>
                    @endif
                @endif
            @endforeach
        </nav>
        <div class="sidebar-bottom">
            <a class="sidebar-link" href="{{ route('home') }}">View news site</a>
            <form method="post" action="{{ route('logout') }}">@csrf<button class="sidebar-link">Sign out · {{ auth()->user()->name }}</button></form>
        </div>
    </aside>
    <main class="admin-content">
        @if(session('status'))<div class="status" role="status">{{ session('status') }}</div>@endif
        @if($errors->any())<div class="errors" role="alert">{{ $errors->first() }}</div>@endif
        @yield('content')
    </main>
</div>
</body>
</html>