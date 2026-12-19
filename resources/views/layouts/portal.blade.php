<!doctype html>
<html lang="{{ $language ?? app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', \App\Helpers\PortalLang::t('brand_name'))</title>
    <meta name="description" content="@yield('description', \App\Helpers\PortalLang::t('welcome_msg'))">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700;800;900&family=Inter:wght@400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,600;0,700;0,800;0,900;1,600;1,700&family=Merriweather:ital,wght@0,300;0,400;0,700;1,300;1,400&family=Mukta:wght@300;400;500;600;700;800&family=Hind:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}?v={{ filemtime(public_path('css/portal.css')) }}">
    @stack('head')
</head>
<body>
    <!-- Skip to Main Content Link (WCAG 2.2 SC 2.4.1 Bypass Blocks) -->
    <a href="#mainContent" class="skip-to-content">{{ \App\Helpers\PortalLang::t('skip_to_content') }}</a>

    <!-- 0. READING SCROLL PROGRESS BAR -->
    <div id="readingProgressBar"></div>

    <!-- 1. TOP BAR WITH RUNNING TICKER -->
    <div class="top-bar">
        <div class="top-bar-inner">
            <div class="top-bar-left">
                <span class="breaking-badge">
                    <span class="live-dot"></span>
                    {{ \App\Helpers\PortalLang::t('breaking_news') }}
                </span>

                <!-- Smooth Running Marquee Ticker -->
                <div class="running-bar-wrapper">
                    <div class="running-bar-track">
                        <!-- Group 1 -->
                        <span class="running-bar-item">
                            @if(isset($breakingNews) && $breakingNews->isNotEmpty())
                                @foreach($breakingNews as $item)
                                    <span style="color:#f43f5e; display:inline-flex; align-items:center; margin-right:6px;">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                                    </span>
                                    <a href="{{ route('news.show', $item->slug) }}">{{ $item->title }}</a>
                                    <span class="running-bar-divider">•</span>
                                @endforeach
                            @else
                                <span style="color:#f43f5e; display:inline-flex; align-items:center; margin-right:6px;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                                </span>
                                <a href="{{ route('home') }}">{{ \App\Helpers\PortalLang::t('welcome_msg') }}</a>
                                <span class="running-bar-divider">•</span>
                            @endif
                            <span>{{ \App\Helpers\PortalLang::t('welcome_msg') }}</span>
                            <span class="running-bar-divider">•</span>
                            <span>{{ \App\Helpers\PortalLang::t('grassroots_msg') }}</span>
                            <span class="running-bar-divider">•</span>
                        </span>

                        <!-- Group 2 (Duplicate for continuous loop) -->
                        <span class="running-bar-item">
                            @if(isset($breakingNews) && $breakingNews->isNotEmpty())
                                @foreach($breakingNews as $item)
                                    <span style="color:#f43f5e; display:inline-flex; align-items:center; margin-right:6px;">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                                    </span>
                                    <a href="{{ route('news.show', $item->slug) }}">{{ $item->title }}</a>
                                    <span class="running-bar-divider">•</span>
                                @endforeach
                            @else
                                <span style="color:#f43f5e; display:inline-flex; align-items:center; margin-right:6px;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                                </span>
                                <a href="{{ route('home') }}">{{ \App\Helpers\PortalLang::t('welcome_msg') }}</a>
                                <span class="running-bar-divider">•</span>
                            @endif
                            <span>{{ \App\Helpers\PortalLang::t('welcome_msg') }}</span>
                            <span class="running-bar-divider">•</span>
                            <span>{{ \App\Helpers\PortalLang::t('grassroots_msg') }}</span>
                            <span class="running-bar-divider">•</span>
                        </span>
                    </div>
                </div>
            </div>

            <div class="top-bar-right">
                <!-- Language Selector -->
                <div class="lang-select-wrap">
                    <button class="lang-btn" id="langToggleBtn" type="button" aria-label="Select Language">
                        @php
                            $currLang = \App\Helpers\PortalLang::current();
                            $langLabel = match($currLang) {
                                'hi' => 'हिन्दी',
                                'gu' => 'ગુજરાતી',
                                default => 'English'
                            };
                        @endphp
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path><path d="M2 12h20"></path></svg>
                        <span>{{ $langLabel }}</span>
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div class="lang-dropdown" id="langDropdownMenu">
                        <a href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}">English</a>
                        <a href="{{ request()->fullUrlWithQuery(['lang' => 'hi']) }}">हिन्दी</a>
                        <a href="{{ request()->fullUrlWithQuery(['lang' => 'gu']) }}">ગુજરાતી</a>
                    </div>
                </div>

                <!-- Dark Mode Toggle -->
                <button class="dark-toggle-btn" id="themeToggleBtn" title="{{ \App\Helpers\PortalLang::t('toggle_dark_theme') }}" type="button" aria-label="{{ \App\Helpers\PortalLang::t('toggle_dark_theme') }}">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path>
                    </svg>
                </button>

                <!-- Staff Controls (if logged in) -->
                @auth
                    <div class="lang-select-wrap">
                        <button class="top-login-btn" id="userMenuBtn" type="button" style="background:rgba(255,255,255,0.08); cursor:pointer;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="5"></circle>
                                <path d="M20 21a8 8 0 0 0-16 0"></path>
                            </svg>
                            <span>{{ Auth::user()->name }}</span>
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <div class="lang-dropdown" id="userDropdownMenu" style="min-width:160px;">
                            <a href="{{ url('/admin') }}" style="display:flex; align-items:center; gap:8px;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                <span>{{ \App\Helpers\PortalLang::t('staff_cms') }}</span>
                            </a>
                            <form method="post" action="{{ route('logout') }}" style="margin:0;">
                                @csrf
                                <button type="submit" style="width:100%; text-align:left; background:none; border:none; padding:8px 14px; color:#f87171; font-size:12px; cursor:pointer; display:flex; align-items:center; gap:8px;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                                    <span>{{ \App\Helpers\PortalLang::t('sign_out') }}</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </div>

    <!-- 2. MASTHEAD -->
    <header class="masthead">
        <div class="masthead-inner">
            <!-- Left: Date & Weather -->
            <div class="masthead-left">
                <span class="masthead-date">{{ \App\Helpers\PortalLang::formatDate(now()) }}</span>
                <span class="masthead-weather">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="4"></circle>
                        <path d="M12 2v2"></path>
                        <path d="M12 20v2"></path>
                        <path d="m4.93 4.93 1.41 1.41"></path>
                        <path d="m17.66 17.66 1.41 1.41"></path>
                        <path d="M2 12h2"></path>
                        <path d="M20 12h2"></path>
                        <path d="m6.34 17.66-1.41 1.41"></path>
                        <path d="m19.07 4.93-1.41 1.41"></path>
                    </svg>
                    {{ \App\Helpers\PortalLang::t('weather_loc') }}
                </span>
            </div>

            <!-- Center: Logo & Tagline -->
            <div class="masthead-center">
                <a href="{{ route('home') }}" class="brand-logo-wrap" aria-label="{{ \App\Helpers\PortalLang::t('brand_name') }}">
                    <img src="{{ asset('images/baaz-logo.png') }}" alt="{{ \App\Helpers\PortalLang::t('brand_name') }}" class="brand-logo-img" width="88" height="88">
                </a>
                <!-- <div class="tagline-container">
                    <span class="tagline-rule"></span>
                    <span class="tagline-text">{{ \App\Helpers\PortalLang::t('tagline') }}</span>
                    <span class="tagline-rule"></span>
                </div> -->
            </div>

            <!-- Right: Search Button & Mobile Toggle -->
            <div class="masthead-right">
                <button type="button" class="search-pill-btn" onclick="openSearchModal()" title="{{ \App\Helpers\PortalLang::t('search_news') }} (Ctrl+K)" aria-label="{{ \App\Helpers\PortalLang::t('search_news') }}">
                    <span style="display:flex; align-items:center; gap:6px;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg>
                        <span class="search-label-text">{{ \App\Helpers\PortalLang::t('search_short') }}</span>
                    </span>
                    <span class="kbd-pill">⌘K</span>
                </button>

                <button type="button" class="mobile-menu-btn" onclick="toggleMobileDrawer()" aria-label="{{ \App\Helpers\PortalLang::t('open_nav_drawer') }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"></line><line x1="4" x2="20" y1="6" y2="6"></line><line x1="4" x2="20" y1="18" y2="18"></line></svg>
                </button>
            </div>
        </div>
    </header>

        <!-- 3. NAVIGATION BAR (CLEAN & MODERN EDITORIAL BAR) -->
    @php
        $navCategories = ($categories ?? null) ?: (\Illuminate\Support\Facades\Schema::hasTable('categories') ? \App\Models\Category::where('is_active', true)->with('subCategories')->orderBy('order_index')->get() : collect());
        $currSlug = request('slug', isset($category) ? $category->slug : '');
        $navVisibleCount = 7; // categories shown in the bar; the rest go under "More"
        $defaultCategories = [
            'national-news' => 'National News',
            'madhya-pradesh' => 'Madhya Pradesh',
            'chhattisgarh' => 'Chhattisgarh',
            'uttar-pradesh' => 'Uttar Pradesh',
            'politics' => 'Politics',
            'entertainment' => 'Entertainment',
            'sports' => 'Sports',
            'jobs-education' => 'Jobs & Education',
            'health' => 'Health',
            'lifestyle' => 'Lifestyle',
            'technology' => 'Technology',
            'world' => 'World',
        ];
        $catIcons = [
            'national-news' => '🇮🇳',
            'madhya-pradesh' => '📍',
            'chhattisgarh' => '📍',
            'uttar-pradesh' => '📍',
            'politics' => '🏛️',
            'entertainment' => '🎬',
            'sports' => '🏏',
            'jobs-education' => '🎓',
            'health' => '🏥',
            'lifestyle' => '🌱',
            'technology' => '💻',
            'world' => '🌍',
        ];

        $usingDb = $navCategories->isNotEmpty();
        $visibleCats = $navCategories->take($navVisibleCount);
        $moreCats = $navCategories->slice($navVisibleCount);
        $visibleDefaults = array_slice($defaultCategories, 0, $navVisibleCount, true);
        $moreDefaults = array_slice($defaultCategories, $navVisibleCount, null, true);
        $hasMore = $usingDb ? $moreCats->isNotEmpty() : !empty($moreDefaults);
        $moreActive = $usingDb
            ? $moreCats->contains(fn ($c) => $c->slug === $currSlug)
            : array_key_exists($currSlug, $moreDefaults);
    @endphp
    <nav class="site-nav-bar" aria-label="Main Navigation">
        <div class="site-nav-inner">
            <!-- Home -->
            <a href="{{ route('home') }}" class="nav-item-link nav-home-link {{ request()->routeIs('home') ? 'active' : '' }}" aria-label="{{ \App\Helpers\PortalLang::t('nav_home') }}">
                <span>{{ \App\Helpers\PortalLang::t('nav_home') }}</span>
            </a>

            @if($usingDb)
                @foreach($visibleCats as $catItem)
                    @php
                        $activeSubs = $catItem->subCategories->where('is_active', true);
                        $hasSub = $activeSubs->isNotEmpty();
                        $isActive = ($currSlug === $catItem->slug);
                        $catName = $catItem->display_name ?? \App\Helpers\PortalLang::categoryName($catItem->slug, $catItem->name);
                        $ddCount = $activeSubs->count() + ($catItem->slug === 'politics' ? 2 : 0);
                    @endphp
                    @if($hasSub)
                        <div class="nav-item-wrap">
                            <a href="{{ route('category.show', $catItem->slug) }}" class="nav-item-link {{ $isActive ? 'active' : '' }}">
                                {{ $catName }}
                                <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                            </a>
                            <div class="nav-dropdown-menu {{ $ddCount > 5 ? 'is-cols' : '' }}">
                                <a href="{{ route('category.show', $catItem->slug) }}" class="dd-head">{{ $catName }}</a>
                                <div class="dd-grid">
                                    @if($catItem->slug === 'politics')
                                        <a href="{{ route('elections') }}">{{ \App\Helpers\PortalLang::t('nav_live_elections') }}</a>
                                        <a href="{{ route('fact-check') }}">{{ \App\Helpers\PortalLang::t('nav_fact_check_desk') }}</a>
                                    @endif
                                    @foreach($activeSubs as $sub)
                                        <a href="{{ route('category.show', $catItem->slug) }}?sub={{ $sub->slug }}">{{ $sub->name }}</a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('category.show', $catItem->slug) }}" class="nav-item-link {{ $isActive ? 'active' : '' }}">
                            {{ $catName }}
                        </a>
                    @endif
                @endforeach
            @else
                @foreach($visibleDefaults as $dSlug => $dName)
                    @if($dSlug === 'politics')
                        <div class="nav-item-wrap">
                            <a href="{{ route('category.show', 'politics') }}" class="nav-item-link {{ ($currSlug === 'politics') ? 'active' : '' }}">
                                {{ \App\Helpers\PortalLang::categoryName('politics', 'Politics') }}
                                <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                            </a>
                            <div class="nav-dropdown-menu">
                                <a href="{{ route('category.show', 'politics') }}">{{ \App\Helpers\PortalLang::t('nav_national_regional') }}</a>
                                <a href="{{ route('elections') }}">{{ \App\Helpers\PortalLang::t('nav_live_elections') }}</a>
                                <a href="{{ route('fact-check') }}">{{ \App\Helpers\PortalLang::t('nav_fact_check_desk') }}</a>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('category.show', $dSlug) }}" class="nav-item-link {{ ($currSlug === $dSlug) ? 'active' : '' }}">
                            {{ \App\Helpers\PortalLang::categoryName($dSlug, $dName) }}
                        </a>
                    @endif
                @endforeach
            @endif

            @if($hasMore)
                <!-- More menu: the categories that do not fit in the bar -->
                @php $moreCount = $usingDb ? $moreCats->count() : count($moreDefaults); @endphp
                <div class="nav-item-wrap nav-more">
                    <button type="button" class="nav-item-link nav-more-btn {{ $moreActive ? 'active' : '' }}" aria-haspopup="true" aria-expanded="false">
                        {{ \App\Helpers\PortalLang::t('nav_more') }}
                        <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div class="nav-dropdown-menu {{ $moreCount > 5 ? 'is-cols' : '' }}">
                        <div class="dd-grid">
                            @if($usingDb)
                                @foreach($moreCats as $catItem)
                                    <a href="{{ route('category.show', $catItem->slug) }}" class="{{ $currSlug === $catItem->slug ? 'current' : '' }}">
                                        {{ $catItem->display_name ?? \App\Helpers\PortalLang::categoryName($catItem->slug, $catItem->name) }}
                                    </a>
                                @endforeach
                            @else
                                @foreach($moreDefaults as $dSlug => $dName)
                                    <a href="{{ route('category.show', $dSlug) }}" class="{{ $currSlug === $dSlug ? 'current' : '' }}">
                                        {{ \App\Helpers\PortalLang::categoryName($dSlug, $dName) }}
                                    </a>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </nav>

    <!-- 5. MAIN BODY CONTENT -->
    <main class="page-main-wrap" id="mainContent" tabindex="-1">
        <div class="page-container">
            @yield('content')
        </div>
    </main>

    <!-- 6. FOOTER -->
    <footer class="site-footer">
        <div class="footer-inner">
            <div>
                <!-- <div class="footer-brand">{{ \App\Helpers\PortalLang::t('brand_name') }}</div> -->
                <img src="{{ asset('images/baaz-logo.png') }}" alt="{{ \App\Helpers\PortalLang::t('brand_name') }}" style="height:70px;width:70px;border-radius:50%;display:block;margin-bottom:12px;">
                <p class="footer-desc">
                    {{ \App\Helpers\PortalLang::t('footer_about_desc') }}
                </p>
                <div style="margin-top:16px;">
                    <span style="display:inline-block; font-size:11px; padding:5px 10px; background:rgba(255,255,255,0.06); border-radius:6px; color:var(--text-muted); border:1px solid rgba(255,255,255,0.08);">
                        {{ \App\Helpers\PortalLang::t('footer_ethics_badge') }}
                    </span>
                </div>
                <!-- <div style="margin-top:18px;">
                    <div style="font-size:11.5px; font-weight:700; text-transform:uppercase; letter-spacing:0.8px; color:#ffffff; margin-bottom:10px;">
                        {{ \App\Helpers\PortalLang::t('follow_us') }}
                    </div>
                    @include('components.social-links')
                </div> -->
            </div>
            <div>
                <h4 class="footer-col-title">{{ \App\Helpers\PortalLang::t('footer_categories') }}</h4>
                <ul class="footer-link-list">
                    @foreach(($categories ?? collect())->take(6) as $cat)
                        <li><a href="{{ route('category.show', $cat->slug) }}">{{ $cat->display_name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h4 class="footer-col-title">{{ \App\Helpers\PortalLang::t('footer_quick_links') }}</h4>
                <ul class="footer-link-list">
                    <!-- <li><a href="{{ route('videos') }}">{{ \App\Helpers\PortalLang::t('nav_videos') }}</a></li>
                    <li><a href="{{ route('elections') }}">{{ \App\Helpers\PortalLang::t('nav_live_elections') }}</a></li>
                    <li><a href="{{ route('sports') }}">{{ \App\Helpers\PortalLang::t('nav_live_sports') }}</a></li> -->
                    <li><a href="{{ route('login') }}">{{ \App\Helpers\PortalLang::t('staff_editor_login') }}</a></li>
                </ul>
            </div>
            <div>
                <h4 class="footer-col-title">{{ \App\Helpers\PortalLang::t('footer_editorial_office') }}</h4>
                <p style="font-size:13px; line-height:1.6; margin-bottom:12px;">
                    {{ \App\Helpers\PortalLang::t('footer_office_address') }}<br>
                    Email: contact@aadivasisamachar.com
                </p>
                <p style="font-size:12px; color:var(--text-muted);">
                    {{ \App\Helpers\PortalLang::t('footer_office_tagline') }}
                </p>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} {{ \App\Helpers\PortalLang::t('brand_name') }}. {{ \App\Helpers\PortalLang::t('footer_copyright') }}</span>
            <!-- <span>{{ \App\Helpers\PortalLang::t('tagline') }}</span> -->
        </div>
    </footer>

    <!-- 7. COMMAND SEARCH MODAL (Ctrl+K) -->
    <div class="search-modal-overlay" id="searchModalOverlay" onclick="closeSearchModal(event)">
        <div class="search-modal-box" onclick="event.stopPropagation()">
            <form class="modal-search-form" action="{{ route('search') }}" method="GET">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--brand-color);"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg>
                <input type="search" name="q" id="modalSearchInput" placeholder="{{ \App\Helpers\PortalLang::t('search_modal_placeholder') }}" autocomplete="off">
                <button type="button" onclick="closeSearchModal(null)" style="background:none; border:none; color:var(--text-muted); cursor:pointer;" aria-label="Close search">
                    <span class="kbd-pill">ESC</span>
                </button>
            </form>
            <div class="modal-search-tags">
                <span style="font-size:11px; font-weight:700; color:var(--text-muted); text-transform:uppercase;">{{ \App\Helpers\PortalLang::t('popular_label') }}</span>
                <a href="{{ route('search', ['q' => 'Elections']) }}" class="trending-tag">#Elections2026</a>
                <a href="{{ route('search', ['q' => 'Social Justice']) }}" class="trending-tag">#SocialJustice</a>
                <a href="{{ route('search', ['q' => 'Cricket']) }}" class="trending-tag">#Cricket</a>
                <a href="{{ route('search', ['q' => 'Constitution']) }}" class="trending-tag">#Constitution</a>
                <a href="{{ route('search', ['q' => 'Investigation']) }}" class="trending-tag">#GroundReport</a>
            </div>
        </div>
    </div>

    <!-- 8. RESPONSIVE MOBILE NAVIGATION DRAWER -->
    <div class="mobile-drawer-overlay" id="mobileDrawerOverlay" onclick="toggleMobileDrawer(false)">
        <nav class="mobile-drawer" id="mobileDrawer" onclick="event.stopPropagation()" aria-label="Mobile Navigation Drawer">
            <!-- Drawer Header -->
            <div style="display:flex; justify-content:space-between; align-items:center; padding:18px 20px; border-bottom:1px solid var(--border-color); background:var(--card-bg);">
                <div>
                    <img src="{{ asset('images/baaz-logo.png') }}" alt="{{ \App\Helpers\PortalLang::t('brand_name') }}" style="height:44px;width:44px;border-radius:50%;display:block;">
                    <!-- <div style="font-size:10px; color:var(--text-muted); font-weight:600; text-transform:uppercase; letter-spacing:1px; margin-top:2px;">
                        {{ \App\Helpers\PortalLang::t('tagline') }}
                    </div> -->
                </div>
                <button type="button" onclick="toggleMobileDrawer(false)" style="background:var(--page-bg); border:1px solid var(--border-color); border-radius:8px; color:var(--text-main); cursor:pointer; width:38px; height:38px; display:flex; align-items:center; justify-content:center;" aria-label="Close menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>

            <!-- Language & Quick Mode Strip -->
            @php
                $currLang = \App\Helpers\PortalLang::current();
            @endphp
            <div style="padding:14px 20px; background:var(--page-bg); border-bottom:1px solid var(--border-color); display:flex; flex-direction:column; gap:10px;">
                <div style="font-size:11px; font-weight:800; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.5px;">
                    {{ \App\Helpers\PortalLang::t('language_label') }}
                </div>
                <div style="display:flex; gap:8px;">
                    <a href="{{ request()->fullUrlWithQuery(['lang' => 'hi']) }}" style="flex:1; text-align:center; padding:8px 6px; border-radius:8px; font-size:12.5px; font-weight:700; text-decoration:none; transition:all 0.2s; {{ $currLang === 'hi' ? 'background:var(--brand-color); color:#ffffff; box-shadow:0 2px 8px var(--brand-glow);' : 'background:var(--card-bg); color:var(--text-main); border:1px solid var(--border-color);' }}">
                        हिन्दी
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}" style="flex:1; text-align:center; padding:8px 6px; border-radius:8px; font-size:12.5px; font-weight:700; text-decoration:none; transition:all 0.2s; {{ $currLang === 'en' ? 'background:var(--brand-color); color:#ffffff; box-shadow:0 2px 8px var(--brand-glow);' : 'background:var(--card-bg); color:var(--text-main); border:1px solid var(--border-color);' }}">
                        English
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['lang' => 'gu']) }}" style="flex:1; text-align:center; padding:8px 6px; border-radius:8px; font-size:12.5px; font-weight:700; text-decoration:none; transition:all 0.2s; {{ $currLang === 'gu' ? 'background:var(--brand-color); color:#ffffff; box-shadow:0 2px 8px var(--brand-glow);' : 'background:var(--card-bg); color:var(--text-main); border:1px solid var(--border-color);' }}">
                        ગુજરાતી
                    </a>
                </div>
            </div>

            <!-- Navigation Links -->
            <div style="padding:14px 16px; display:flex; flex-direction:column; gap:4px;">
                <a href="{{ route('home') }}" style="padding:11px 14px; border-radius:10px; font-weight:700; font-size:14.5px; color:var(--text-main); display:flex; align-items:center; gap:10px; {{ request()->routeIs('home') ? 'background:var(--page-bg); color:var(--brand-color); font-weight:800;' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    <span>{{ \App\Helpers\PortalLang::t('nav_home') }}</span>
                </a>
                <!-- <a href="{{ route('elections') }}" style="padding:11px 14px; border-radius:10px; font-weight:750; font-size:14.5px; color:var(--brand-color); display:flex; align-items:center; gap:8px; background:rgba(225, 6, 0, 0.08);">
                    <span style="width:7px; height:7px; background:var(--brand-color); border-radius:50%; display:inline-block; animation:pulseDot 1.4s infinite;"></span>
                    <span>🗳️ {{ \App\Helpers\PortalLang::t('nav_live_elections') }}</span>
                </a> -->
                <a href="{{ route('sports') }}" style="padding:11px 14px; border-radius:10px; font-weight:700; font-size:14.5px; color:var(--text-main); display:flex; align-items:center; gap:10px;">
                    <span>🏏</span>
                    <span>{{ \App\Helpers\PortalLang::t('nav_live_sports') }}</span>
                </a>
                <div style="height:1px; background:var(--border-color); margin:6px 0;"></div>
                @if($navCategories->isNotEmpty())
                    @foreach($navCategories as $catItem)
                        @php
                            $catIcon = $catIcons[$catItem->slug] ?? '📁';
                            $isActive = ($currSlug === $catItem->slug);
                            $catName = $catItem->display_name ?? \App\Helpers\PortalLang::categoryName($catItem->slug, $catItem->name);
                        @endphp
                        <a href="{{ route('category.show', $catItem->slug) }}" style="padding:10px 14px; border-radius:8px; font-weight:600; font-size:14px; color:var(--text-main); display:flex; align-items:center; gap:10px; {{ $isActive ? 'background:var(--page-bg); color:var(--brand-color); font-weight:700;' : '' }}">
                            <span>{{ $catIcon }}</span>
                            <span>{{ $catName }}</span>
                        </a>
                    @endforeach
                @else
                    @foreach($defaultCategories as $dSlug => $dName)
                        @php
                            $catIcon = $catIcons[$dSlug] ?? '📁';
                            $isActive = ($currSlug === $dSlug);
                        @endphp
                        <a href="{{ route('category.show', $dSlug) }}" style="padding:10px 14px; border-radius:8px; font-weight:600; font-size:14px; color:var(--text-main); display:flex; align-items:center; gap:10px; {{ $isActive ? 'background:var(--page-bg); color:var(--brand-color); font-weight:700;' : '' }}">
                            <span>{{ $catIcon }}</span>
                            <span>{{ \App\Helpers\PortalLang::categoryName($dSlug, $dName) }}</span>
                        </a>
                    @endforeach
                @endif
                <a href="{{ route('fact-check') }}" style="padding:10px 14px; border-radius:8px; font-weight:600; font-size:14px; color:var(--text-main); display:flex; align-items:center; gap:10px;">
                    <span>🛡️</span>
                    <span>{{ \App\Helpers\PortalLang::t('nav_fact_check_desk') }}</span>
                </a>
            </div>

            <!-- Drawer Footer -->
            <div style="margin-top:auto; padding:18px 20px; border-top:1px solid var(--border-color); background:var(--card-bg); display:flex; flex-direction:column; gap:12px;">
                <div style="display:flex; flex-direction:column; gap:8px;">
                    <span style="font-size:12px; color:var(--text-muted); font-weight:700; text-transform:uppercase; letter-spacing:0.6px;">{{ \App\Helpers\PortalLang::t('follow_us') }}</span>
                    @include('components.social-links', ['class' => 'social-links-drawer'])
                </div>
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <span style="font-size:13px; color:var(--text-muted); font-weight:600;">{{ \App\Helpers\PortalLang::t('dark_theme') }}</span>
                    <button type="button" class="dark-toggle-btn" onclick="document.getElementById('themeToggleBtn').click()" style="padding:6px 14px; font-size:12px; font-weight:700; border-radius:8px;">
                        {{ \App\Helpers\PortalLang::t('toggle_mode') }}
                    </button>
                </div>
                <a href="{{ route('login') }}" style="text-align:center; padding:11px; background:var(--brand-color); color:#ffffff; border-radius:8px; font-size:13.5px; font-weight:700; text-decoration:none;">
                    {{ \App\Helpers\PortalLang::t('staff_cms_login') }}
                </a>
            </div>
        </nav>
    </div>

    <!-- 10. DOCKED MOBILE APP BAR (PHONES & TABLETS) -->
    <nav class="mobile-bottom-dock" aria-label="Mobile Bottom App Bar">
        <!-- Home -->
        <a href="{{ route('home') }}" class="dock-tab {{ request()->routeIs('home') ? 'active' : '' }}" aria-label="{{ \App\Helpers\PortalLang::t('nav_home') }}">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            <span class="dock-tab-label">{{ \App\Helpers\PortalLang::t('nav_home') }}</span>
        </a>

        <!-- Videos -->
        <a href="{{ route('videos') }}" class="dock-tab {{ request()->routeIs('videos') ? 'active' : '' }}" aria-label="{{ \App\Helpers\PortalLang::t('nav_videos') }}">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="23 7 16 12 23 17 23 7"></polygon><rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect></svg>
            <span class="dock-tab-label">{{ \App\Helpers\PortalLang::t('nav_videos') }}</span>
        </a>

        <!-- Search -->
        <button type="button" class="dock-tab" onclick="openSearchModal()" aria-label="{{ \App\Helpers\PortalLang::t('dock_search') }}">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg>
            <span class="dock-tab-label">{{ \App\Helpers\PortalLang::t('dock_search') }}</span>
        </button>

        <!-- Menu Drawer -->
        <button type="button" class="dock-tab" onclick="toggleMobileDrawer(true)" aria-label="{{ \App\Helpers\PortalLang::t('open_nav_drawer') }}">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"></line><line x1="4" x2="20" y1="6" y2="6"></line><line x1="4" x2="20" y1="18" y2="18"></line></svg>
            <span class="dock-tab-label">{{ \App\Helpers\PortalLang::t('dock_menu') }}</span>
        </button>
    </nav>

    <!-- 9. FLOATING BACK TO TOP BUTTON -->
    <button type="button" id="backToTopBtn" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" aria-label="Scroll back to top">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
    </button>

    <!-- Global Toast Container -->
    <div id="portalToast" class="portal-toast" role="status" aria-live="polite">
        <span id="portalToastIcon" class="portal-toast-icon">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
        </span>
        <span id="portalToastMessage">{{ \App\Helpers\PortalLang::t('link_copied') }}</span>
    </div>

    <script>
        // 0. Scroll Progress Bar & Back-to-Top Button
        window.addEventListener('scroll', () => {
            const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled = (winScroll / height) * 100;
            const progressEl = document.getElementById('readingProgressBar');
            if (progressEl) progressEl.style.width = scrolled + '%';

            const backBtn = document.getElementById('backToTopBtn');
            if (backBtn) {
                if (winScroll > 320) backBtn.classList.add('visible');
                else backBtn.classList.remove('visible');
            }
        });

        // 1. Language dropdown toggle
        const langBtn = document.getElementById('langToggleBtn');
        const langDropdown = document.getElementById('langDropdownMenu');
        if (langBtn && langDropdown) {
            langBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                langDropdown.classList.toggle('show');
            });
            document.addEventListener('click', () => {
                langDropdown.classList.remove('show');
            });
        }

        // 2. Navigation Item Dropdown Toggle
        const navWraps = document.querySelectorAll('.nav-item-wrap');
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.nav-item-wrap')) {
                navWraps.forEach(w => w.classList.remove('open'));
            }
        });

        // 3. Dark Theme toggle with persistent localStorage
        const themeBtn = document.getElementById('themeToggleBtn');
        if (localStorage.getItem('news_theme') === 'dark') {
            document.body.classList.add('dark-theme');
        } else {
            document.body.classList.add('light-theme');
        }
        if (themeBtn) {
            themeBtn.addEventListener('click', () => {
                const isLight = document.body.classList.toggle('light-theme');
                document.body.classList.toggle('dark-theme', !isLight);
                localStorage.setItem('news_theme', isLight ? 'light' : 'dark');
            });
        }

        // 4. User dropdown toggle
        const userBtn = document.getElementById('userMenuBtn');
        const userDropdown = document.getElementById('userDropdownMenu');
        if (userBtn && userDropdown) {
            userBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                userDropdown.classList.toggle('show');
            });
            document.addEventListener('click', () => {
                userDropdown.classList.remove('show');
            });
        }

        // 5. Command Search Modal (Ctrl+K / Cmd+K)
        window.openSearchModal = function() {
            const overlay = document.getElementById('searchModalOverlay');
            const input = document.getElementById('modalSearchInput');
            if (overlay) {
                overlay.classList.add('open');
                if (input) setTimeout(() => input.focus(), 100);
            }
        };

        window.closeSearchModal = function(e) {
            if (e && e.target !== e.currentTarget && e.target.id !== 'searchModalOverlay') return;
            const overlay = document.getElementById('searchModalOverlay');
            if (overlay) overlay.classList.remove('open');
        };

        document.addEventListener('keydown', (e) => {
            if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                openSearchModal();
            } else if (e.key === 'Escape') {
                closeSearchModal(null);
                toggleMobileDrawer(false);
            }
        });

        // 6. Mobile Drawer Toggle
        window.toggleMobileDrawer = function(open = true) {
            const overlay = document.getElementById('mobileDrawerOverlay');
            if (!overlay) return;
            if (open) overlay.classList.add('open');
            else overlay.classList.remove('open');
        };

        // 7. Live Breaking News Real-Time Polling (every 45 seconds)
        function pollLiveBreakingNews() {
            const currLang = "{{ request('lang', $language ?? app()->getLocale()) }}";
            fetch(`{{ url('/api/live-breaking') }}?lang=${encodeURIComponent(currLang)}`)
                .then(res => res.json())
                .then(data => {
                    if (data && data.breaking && data.breaking.length > 0) {
                        const track = document.querySelector('.running-bar-track');
                        if (!track) return;

                        let itemsHtml = '';
                        data.breaking.forEach(item => {
                            itemsHtml += `<span style="color:#f43f5e; font-weight:700; margin-right:6px;">⚡</span>
                                <a href="${item.url}">${item.title}</a>
                                <span style="font-size:10.5px; opacity:0.7; margin-left:4px;">(${item.time_ago})</span>
                                <span class="running-bar-divider">•</span>`;
                        });
                        itemsHtml += `<span>${@json(\App\Helpers\PortalLang::t('welcome_msg'))}</span>
                            <span class="running-bar-divider">•</span>
                            <span>${@json(\App\Helpers\PortalLang::t('grassroots_msg'))}</span>
                            <span class="running-bar-divider">•</span>`;

                        track.innerHTML = `<span class="running-bar-item">${itemsHtml}</span><span class="running-bar-item">${itemsHtml}</span>`;
                    }
                })
                .catch(err => console.debug('Live ticker poll:', err));
        }

        // 8. Global Toast Notification Function
        let portalToastTimer = null;
        window.showToast = function(message, type = 'success') {
            const toast = document.getElementById('portalToast');
            const toastMsg = document.getElementById('portalToastMessage');
            const toastIcon = document.getElementById('portalToastIcon');
            if (!toast || !toastMsg) return;

            toastMsg.innerText = message;
            if (toastIcon) {
                toastIcon.className = 'portal-toast-icon ' + type;
                if (type === 'error') {
                    toastIcon.innerHTML = `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>`;
                } else if (type === 'info') {
                    toastIcon.innerHTML = `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>`;
                } else {
                    toastIcon.innerHTML = `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>`;
                }
            }

            toast.classList.add('show');
            if (portalToastTimer) clearTimeout(portalToastTimer);
            portalToastTimer = setTimeout(() => {
                toast.classList.remove('show');
            }, 2800);
        };

        // Run poll every 45s
        setInterval(pollLiveBreakingNews, 45000);

        document.querySelectorAll('.nav-more-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const wrap = btn.closest('.nav-item-wrap');
                const isOpen = wrap.classList.toggle('open');
                btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
        });
    </script>

    @stack('scripts')
</body>
</html>