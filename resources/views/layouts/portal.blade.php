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

    <style>
        :root,
        body.dark-theme {
            --bg-primary: #070D0B;
            --bg-surface: #111A17;
            --accent-primary: #10B981;
            --accent-secondary: #34D399;
            --text-primary: #F8FAFC;
            --text-secondary: #8FA39B;
            --border-subtle: #1E2D28;

            --brand-color: #e10600;
            --brand-dark: #047857;
            --brand-light: rgba(16, 185, 129, 0.14);
            --brand-glow: rgba(225, 6, 0, 0.35);
            --navy-midnight: #070D0B;
            --navy-deep: #111A17;
            --navy-royal: #1E2D28;
            --blue-electric: #10B981;
            --blue-accent: #34D399;
            --topbar-bg: #064E3B;
            --topbar-text: #F8FAFC;
            --breaking-red: #10B981;
            --nav-border: #1E2D28;
            --nav-text: #F8FAFC;
            --active-blue: #10B981;
            --bg-color: #070D0B;
            --card-bg: #111A17;
            --page-bg: #070D0B;
            --text-main: #F8FAFC;
            --text-muted: #8FA39B;
            --text-light: #62756E;
            --border-color: #1E2D28;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.35);
            --shadow-md: 0 4px 14px -2px rgba(0, 0, 0, 0.45), 0 2px 6px -2px rgba(0, 0, 0, 0.30);
            --shadow-lg: 0 16px 32px -4px rgba(0, 0, 0, 0.55), 0 6px 14px -4px rgba(0, 0, 0, 0.35);
            --radius-sm: 4px;
            --radius-md: 8px;
            --radius-lg: 12px;
            --max-w: 1360px;
        }

        /* Light mode palette (toggle state) */
        body.light-theme {
            --bg-primary: #F4FAF7;
            --bg-surface: #FFFFFF;
            --accent-primary: #10B981;
            --accent-secondary: #34D399;
            --text-primary: #111A17;
            --text-secondary: #52665E;
            --border-subtle: #D8E6DF;

            --bg-color: #F4FAF7;
            --card-bg: #FFFFFF;
            --page-bg: #F4FAF7;
            --text-main: #111A17;
            --text-muted: #52665E;
            --text-light: #7B8F87;
            --nav-border: #D8E6DF;
            --nav-text: #111A17;
            --border-color: #D8E6DF;
            --topbar-bg: #064E3B;
            --topbar-text: #F8FAFC;
            --navy-midnight: #111A17;
            --navy-deep: #1E2D28;
            --navy-royal: #D8E6DF;
            --brand-light: rgba(16, 185, 129, 0.14);
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 14px -2px rgba(0, 0, 0, 0.08), 0 2px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-lg: 0 16px 32px -4px rgba(0, 0, 0, 0.12), 0 6px 14px -4px rgba(0, 0, 0, 0.06);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: var(--text-main);
            background: var(--bg-color);
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        a { text-decoration: none; color: inherit; transition: color 0.15s ease; }
        img { display: block; max-width: 100%; height: auto; }

        /* ================= ACCESSIBILITY & FOCUS VISIBLE (WCAG 2.2 AA/AAA) ================= */
        .skip-to-content {
            position: absolute;
            top: -100px;
            left: 16px;
            background: #111A17;
            color: #FFFFFF !important;
            padding: 12px 20px;
            font-size: 14px;
            font-weight: 700;
            z-index: 1000000;
            border-radius: var(--radius-sm);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.4);
            transition: top 0.18s ease-out;
            text-decoration: none;
        }
        .skip-to-content:focus {
            top: 12px;
            outline: 3px solid var(--blue-accent) !important;
            outline-offset: 3px !important;
        }

        :focus-visible {
            outline: 2px solid var(--blue-electric) !important;
            outline-offset: 2px !important;
        }
        body.dark-theme :focus-visible {
            outline: 2px solid var(--blue-accent) !important;
            outline-offset: 2px !important;
        }

        /* ================= REDUCED MOTION (WCAG 2.2 SC 2.3.3) ================= */
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .running-bar-track {
                animation: none !important;
                overflow-x: auto;
            }
            .live-dot, .live-beacon, #readingProgressBar {
                animation: none !important;
            }
        }

        /* ================= HINDI MODERN TYPOGRAPHY ================= */
        html[lang="hi"], html[lang="hi"] body {
            font-family: 'Mukta', 'Hind', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
            letter-spacing: 0.15px;
        }
        html[lang="hi"] h1, html[lang="hi"] h2, html[lang="hi"] h3, html[lang="hi"] h4,
        html[lang="hi"] .spotlight-headline, html[lang="hi"] .velocity-headline,
        html[lang="hi"] .editorial-headline, html[lang="hi"] .card-title,
        html[lang="hi"] .news-card-title, html[lang="hi"] .article-title {
            font-family: 'Mukta', 'Hind', sans-serif !important;
            font-weight: 700 !important;
            line-height: 1.45 !important;
            letter-spacing: 0.2px;
            padding-top: 1px;
        }
        html[lang="hi"] .nav-item-link, html[lang="hi"] .nav-dropdown-menu a,
        html[lang="hi"] .cyber-badge, html[lang="hi"] .trending-label,
        html[lang="hi"] .audio-brief-btn, html[lang="hi"] .btn-glass-tech {
            font-family: 'Mukta', 'Hind', sans-serif !important;
            font-weight: 600;
        }

        /* ================= 0. READING PROGRESS BAR ================= */
        #readingProgressBar {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            width: 0%;
            background: linear-gradient(90deg, var(--brand-dark) 0%, var(--brand-color) 50%, var(--blue-accent) 100%);
            z-index: 999999;
            transition: width 0.1s linear;
        }

        /* ================= 1. TOP BAR & CONTINUOUS RUNNING TICKER ================= */
        .top-bar {
            background: var(--topbar-bg);
            color: var(--topbar-text);
            font-size: 12px;
            border-bottom: 1px solid var(--border-color);
            position: relative;
            z-index: 60;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.35);
        }
        body.dark-theme .top-bar {
            background: var(--topbar-bg);
            border-bottom: 1px solid var(--border-color);
        }
        .top-bar-inner {
            max-width: var(--max-w);
            margin: 0 auto;
            padding: 0 clamp(16px, 2.5vw, 40px);
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .top-bar-left {
            display: flex;
            align-items: center;
            flex: 1;
            min-width: 0;
            height: 100%;
        }
        .breaking-badge {
            background: #F0E66A;
            color: #070D0B;
            font-size: 10.5px;
            font-weight: 850;
            letter-spacing: 0.8px;
            padding: 4px 10px;
            border-radius: var(--radius-sm);
            text-transform: uppercase;
            white-space: nowrap;
            box-shadow: 0 2px 10px rgba(240, 230, 106, 0.28);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
            z-index: 2;
        }
        .breaking-badge .live-dot {
            width: 6px;
            height: 6px;
            background: #070D0B;
            border-radius: 50%;
            display: inline-block;
            animation: pulseDot 1.4s infinite;
        }
        @keyframes pulseDot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(0.85); }
        }

        /* Continuous Running Bar (Marquee) */
        .running-bar-wrapper {
            flex: 1;
            min-width: 0;
            height: 100%;
            overflow: hidden;
            position: relative;
            margin-left: 14px;
            mask-image: linear-gradient(to right, transparent, black 16px, black calc(100% - 24px), transparent);
            -webkit-mask-image: linear-gradient(to right, transparent, black 16px, black calc(100% - 24px), transparent);
        }
        .running-bar-track {
            display: inline-flex;
            align-items: center;
            white-space: nowrap;
            height: 100%;
            animation: marqueeScroll 55s linear infinite;
        }
        .running-bar-track:hover {
            animation-play-state: paused;
        }
        @keyframes marqueeScroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .running-bar-item {
            display: inline-flex;
            align-items: center;
            padding: 0 18px;
            color: var(--border-color);
            font-size: 12px;
            font-weight: 500;
        }
        .running-bar-item a {
            color: #ffffff;
            font-weight: 600;
        }
        .running-bar-item a:hover {
            color: var(--blue-accent);
            text-decoration: underline;
        }
        .running-bar-divider {
            color: var(--text-muted);
            margin: 0 10px;
        }

        .top-bar-right {
            display: flex;
            align-items: center;
            gap: 12px;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .lang-select-wrap {
            position: relative;
        }
        .lang-btn {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #ffffff;
            font-size: 11.5px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: var(--radius-sm);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .lang-btn:hover {
            border-color: rgba(255, 255, 255, 0.45);
            color: #ffffff;
            background: rgba(255, 255, 255, 0.22);
        }
        .lang-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 6px);
            right: 0;
            background: #111A17;
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 8px;
            padding: 6px 0;
            min-width: 130px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.5);
            z-index: 100;
        }
        .lang-dropdown.show { display: block; }
        .lang-dropdown a {
            display: block;
            padding: 8px 14px;
            color: var(--border-color);
            font-size: 12px;
            font-weight: 600;
        }
        .lang-dropdown a:hover {
            background: #111A17;
            color: #ffffff;
        }
        .dark-toggle-btn {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #ffffff;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            min-height: 32px;
            padding: 5px 8px;
            border-radius: var(--radius-sm);
            transition: all 0.2s;
        }
        .dark-toggle-btn:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.22);
            border-color: rgba(255, 255, 255, 0.45);
        }
        .top-login-btn {
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
            font-size: 12px;
            padding: 4px 8px;
            border-radius: var(--radius-sm);
            transition: background 0.2s;
        }
        .top-login-btn:hover {
            background: rgba(255,255,255,0.08);
        }

        /* ================= 2. MASTHEAD ================= */
        .masthead {
            position: relative;
            background-color: var(--bg-color);
            background-image: linear-gradient(rgba(255, 255, 255, 0.45), rgba(255, 255, 255, 0.45)), url('{{ asset('images/baaz-masterhead.png') }}');
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            padding: 24px 24px 20px;
            min-height: 125px;
            border-bottom: 1px solid var(--border-color);
            overflow: hidden;
            transition: background 0.2s;
        }
        body.dark-theme .masthead {
            background-image: linear-gradient(rgba(7, 13, 11, 0.45), rgba(7, 13, 11, 0.45)), url('{{ asset('images/baaz-masterhead.png') }}');
        }
        /* Old site artwork removed */
        .masthead::before,
        .masthead::after {
            content: none;
        }
        .masthead-inner {
            position: relative;
            z-index: 2;
        }

        body.dark-theme .masthead {
            background-color: var(--bg-color);
        }
        body.dark-theme .masthead::before {
            opacity: 0.44;
            filter: brightness(0.75) contrast(1.08);
        }
        body.dark-theme .masthead::after {
            opacity: 0.58;
            filter: brightness(0.78) contrast(1.08);
        }
        body.light-theme .masthead {
            background-color: #FFFFFF;
        }
        body.light-theme .masthead::before {
            opacity: 0.65;
            filter: saturate(0.95) brightness(1.04);
        }
        body.light-theme .masthead::after {
            opacity: 0.95;
            filter: none;
        }

        .masthead-inner {
            max-width: var(--max-w);
            margin: 0 auto;
            padding: 0 clamp(16px, 2.5vw, 40px);
            display: grid;
            grid-template-columns: 280px 1fr 280px;
            align-items: center;
            gap: 20px;
            position: relative;
            z-index: 2;
        }
        /* Soft center fade strictly behind title & tagline */
        .masthead-inner::before {
            content: '';
            position: absolute;
            inset: -24px 0 -20px;
            background: radial-gradient(ellipse 340px 90px at 50% 50%, rgba(255, 255, 255, 0.92) 0%, rgba(255, 255, 255, 0.52) 55%, transparent 100%);
            pointer-events: none;
            z-index: -1;
        }
        body.dark-theme .masthead-inner::before {
            background: radial-gradient(ellipse 340px 90px at 50% 50%, rgba(7, 13, 11, 0.90) 0%, rgba(7, 13, 11, 0.50) 55%, transparent 100%);
        }
        .masthead-left {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding-left: clamp(20px, 3vw, 48px);
        }
        .masthead-date {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.6px;
            color: #111A17;
            text-transform: uppercase;
            text-shadow: 0 0 8px rgba(255, 255, 255, 0.65);
        }
        .masthead-weather {
            font-size: 12px;
            color: #1E293B;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-shadow: 0 0 8px rgba(255, 255, 255, 0.65);
        }
        body.dark-theme .masthead-date {
            color: #F8FAFC;
            text-shadow: 0 0 12px rgba(7, 13, 11, 0.95), 0 1px 3px rgba(0, 0, 0, 0.95);
        }
        body.dark-theme .masthead-weather {
            color: #E2E8F0;
            text-shadow: 0 0 12px rgba(7, 13, 11, 0.95), 0 1px 3px rgba(0, 0, 0, 0.95);
        }

        .masthead-center {
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .brand-logo-wrap {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        .brand-logo {
            font-family: 'Cinzel', 'Playfair Display', Georgia, serif;
            font-size: clamp(26px, 3.8vw, 44px);
            font-weight: 900;
            letter-spacing: 1px;
            color: #059669;
            line-height: 1.1;
            display: inline-block;
            text-shadow: 0 0 18px rgba(255, 255, 255, 0.96), 0 1px 2px rgba(255, 255, 255, 0.95);
            transition: transform 0.2s;
        }
        body.dark-theme .brand-logo {
            color: var(--blue-accent);
            text-shadow: 0 0 22px rgba(7, 13, 11, 0.95), 0 2px 10px rgba(0, 0, 0, 0.95);
        }
        .brand-logo-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--brand-color);
            display: inline-block;
            box-shadow: 0 0 10px var(--brand-glow);
        }
        .brand-logo-wrap:hover .brand-logo {
            transform: scale(1.01);
        }

        .tagline-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            max-width: 460px;
            margin-top: 4px;
        }
        .tagline-rule {
            flex: 1;
            height: 1px;
            background: rgba(5, 150, 105, 0.28);
        }
        body.dark-theme .tagline-rule {
            background: rgba(52, 211, 153, 0.35);
        }
        .tagline-text {
            color: #047857;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            white-space: nowrap;
            text-shadow: 0 0 12px rgba(255, 255, 255, 0.98), 0 1px 2px rgba(255, 255, 255, 0.95);
        }
        body.dark-theme .tagline-text {
            color: #A7F3D0;
            text-shadow: 0 0 14px rgba(7, 13, 11, 0.98), 0 1px 6px rgba(0, 0, 0, 0.95);
        }

        .masthead-right {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
        }
        .search-pill-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            max-width: 240px;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid rgba(16, 185, 129, 0.24);
            border-radius: 9999px;
            padding: 7px 14px;
            cursor: pointer;
            transition: all 0.2s;
            color: var(--text-muted);
            font-size: 12.5px;
            box-shadow: 0 2px 10px rgba(6, 78, 59, 0.12);
        }
        body.dark-theme .search-pill-btn {
            background: rgba(17, 26, 23, 0.92);
            border-color: rgba(255, 255, 255, 0.16);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.4);
        }
        .search-pill-btn:hover {
            border-color: var(--brand-color);
            color: var(--text-main);
            box-shadow: 0 0 0 3px var(--brand-glow);
        }
        .kbd-pill {
            font-family: ui-monospace, SFMono-Regular, monospace;
            font-size: 10px;
            font-weight: 700;
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            padding: 2px 6px;
            border-radius: 4px;
            color: var(--text-muted);
        }

        /* Mobile Hamburger Trigger (WCAG 2.2 SC 2.5.5 AAA touch target) */
        .mobile-menu-btn {
            display: none;
            background: var(--page-bg);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-sm);
            padding: 10px;
            min-width: 44px;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--text-main);
        }

        body.light-theme .masthead-date,
        body.light-theme .masthead-weather {
            color: #111A17;
        }
        body.light-theme .search-pill-btn {
            background: rgba(255, 255, 255, 0.94);
            border-color: rgba(16, 185, 129, 0.24);
            color: var(--text-main);
        }
        /* ================= 3. NAVIGATION BAR (CLEAN & MODERN EDITORIAL BAR) ================= */
        .site-nav-bar {
            background: #FFFFFF;
            border-top: none;
            border-bottom: 1px solid var(--border-color, var(--border-color));
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.02);
            transition: all 0.2s;
        }
        body.dark-theme .site-nav-bar {
            background: #111A17;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: none;
        }
        .site-nav-inner {
            max-width: var(--max-w);
            margin: 0 auto;
            padding: 0 clamp(16px, 2.5vw, 40px);
            display: flex;
            align-items: center;
            justify-content: center;
            justify-content: safe center;
            gap: 6px;
            position: relative;
            overflow-x: auto;
            scrollbar-width: none;
            -webkit-overflow-scrolling: touch;
        }
        .site-nav-inner::-webkit-scrollbar {
            display: none;
        }

        .nav-item-wrap {
            position: relative;
            display: inline-flex;
            align-items: center;
        }
        .nav-item-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 14px 14px;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--nav-text);
            white-space: nowrap;
            position: relative;
            transition: color 0.15s ease, background-color 0.15s ease;
            text-transform: capitalize;
            letter-spacing: 0.1px;
            border-radius: 0;
            cursor: pointer;
            text-decoration: none;
            box-shadow: none;
        }
        .nav-item-link:hover {
            color: #070D0B;
            background: #F0E66A;
        }
        .nav-item-link.nav-live-link {
            color: var(--brand-color) !important;
            font-weight: 700;
        }
        .nav-item-link.active {
            color: var(--brand-color);
            background: transparent;
            font-weight: 700;
            box-shadow: none;
        }
        .nav-item-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 12px;
            right: 12px;
            height: 2.5px;
            background: var(--brand-color);
            border-radius: 2px 2px 0 0;
        }
        body.dark-theme .nav-item-link {
            color: var(--nav-text);
        }
        body.dark-theme .nav-item-link:hover {
            color: #070D0B;
            background: #F0E66A;
        }
        body.dark-theme .nav-item-link.active {
            color: var(--blue-accent);
            background: transparent;
        }
        body.dark-theme .nav-item-link.active::after {
            background: var(--blue-accent);
        }
        .nav-chevron {
            width: 8px;
            height: 5px;
            margin-left: 2px;
            transition: transform 0.2s ease;
            opacity: 0.75;
            stroke: currentColor;
        }
        .nav-item-wrap:hover .nav-chevron,
        .nav-item-wrap.open .nav-chevron {
            transform: rotate(180deg);
        }

        .nav-dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            background: #111A17;
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 10px;
            padding: 6px 0;
            min-width: 200px;
            box-shadow: 0 14px 36px rgba(0, 0, 0, 0.4);
            z-index: 1000;
        }
        .nav-dropdown-menu::before {
            content: '';
            position: absolute;
            top: -10px;
            left: 0;
            right: 0;
            height: 10px;
        }
        .nav-item-wrap:hover .nav-dropdown-menu,
        .nav-item-wrap.open .nav-dropdown-menu {
            display: block !important;
        }
        .nav-dropdown-menu a {
            display: block;
            padding: 9px 18px;
            font-size: 13px;
            font-weight: 550;
            color: var(--page-bg);
            text-align: left;
            white-space: nowrap;
            transition: background 0.15s, color 0.15s;
        }
        .nav-dropdown-menu a:hover {
            background: #111A17;
            color: var(--blue-accent);
        }

        /* ================= 4. TRENDING TOPICS PILL BAR ================= */
        .trending-topics-bar {
            background: #FFFFFF;
            border-bottom: 1px solid var(--page-bg);
            padding: 12px 24px 16px;
            font-size: 12px;
        }
        body.dark-theme .trending-topics-bar {
            background: #070D0B;
            border-color: rgba(255, 255, 255, 0.08);
        }
        .trending-topics-inner {
            max-width: var(--max-w);
            margin: 0 auto;
            padding: 0 clamp(16px, 2.5vw, 40px);
            display: flex;
            align-items: center;
            justify-content: flex-start;
            justify-content: safe center;
            gap: 10px;
            overflow-x: auto;
            scrollbar-width: none;
            flex-wrap: nowrap;
        }
        .trending-topics-inner::-webkit-scrollbar {
            display: none;
        }
        .trending-label {
            font-weight: 850;
            color: var(--brand-color);
            text-transform: uppercase;
            letter-spacing: 0.6px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
            font-size: 12px;
            margin-right: 2px;
        }
        body.dark-theme .trending-label {
            color: var(--blue-accent);
        }
        .trending-tag {
            background: var(--page-bg);
            border: 1px solid var(--border-color);
            color: var(--text-muted);
            padding: 4px 13px;
            border-radius: 9999px;
            white-space: nowrap;
            font-weight: 600;
            font-size: 11.5px;
            transition: all 0.2s;
            text-decoration: none;
        }
        body.dark-theme .trending-tag {
            background: var(--card-bg);
            border-color: rgba(255, 255, 255, 0.12);
            color: var(--text-main);
        }
        .trending-tag:hover {
            border-color: var(--blue-accent);
            background: var(--brand-light);
            color: var(--brand-dark);
        }
        body.dark-theme .trending-tag:hover {
            background: rgba(16, 185, 129, 0.2);
            color: var(--blue-accent);
            border-color: var(--brand-color);
        }

        /* ================= 5. BODY LAYOUT ================= */
        .page-main-wrap {
            min-height: 65vh;
            background: var(--page-bg);
            padding-bottom: 60px;
        }
        .page-container {
            max-width: var(--max-w);
            margin: 0 auto;
            padding: 20px clamp(16px, 2.5vw, 40px);
        }

        /* ================= UNIVERSAL NEWS GRID & CARDS ================= */
        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 22px;
        }
        .news-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: var(--shadow-sm);
        }
        .news-card:hover {
            transform: translateY(-3px);
            border-color: var(--brand-color);
            box-shadow: var(--shadow-md);
        }
        .news-card-img-wrap {
            aspect-ratio: 16/9;
            overflow: hidden;
            background: #111A17;
            display: block;
        }
        .news-card-img-wrap img, .news-card > a > img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        .news-card:hover img {
            transform: scale(1.04);
        }
        .news-card-body {
            padding: 18px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .news-card-body h3 {
            font-size: 16.5px;
            font-weight: 800;
            line-height: 1.35;
            margin-bottom: 8px;
            color: var(--text-main);
        }
        .news-card-body p {
            font-size: 13.5px;
            color: var(--text-muted);
            line-height: 1.55;
            margin-top: auto;
        }
        @media (max-width: 640px) {
            .news-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
            .news-card-body {
                padding: 14px;
            }
            .news-card-body h3 {
                font-size: 15.5px;
            }
        }

        /* ================= 6. FOOTER ================= */
        .site-footer {
            background: #111A17;
            color: var(--text-muted);
            border-top: 3px solid var(--brand-color);
            padding: 56px clamp(16px, 2.5vw, 40px) 32px;
        }
        .footer-inner {
            max-width: var(--max-w);
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 40px;
        }
        .footer-brand {
            font-family: 'Cinzel', serif;
            font-size: 26px;
            font-weight: 900;
            color: #FFFFFF;
            margin-bottom: 12px;
        }
        .footer-desc {
            font-size: 13px;
            line-height: 1.6;
            color: var(--text-muted);
            max-width: 380px;
        }
        .footer-col-title {
            color: #FFFFFF;
            font-size: 13px;
            text-transform: uppercase;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 16px;
            border-bottom: 2px solid var(--brand-color);
            padding-bottom: 6px;
            display: inline-block;
        }
        .footer-link-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 9px;
            font-size: 13px;
        }
        .footer-link-list a:hover {
            color: #ffffff;
            padding-left: 3px;
        }
        .footer-bottom {
            max-width: var(--max-w);
            margin: 44px auto 0;
            padding-top: 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            font-size: 12px;
        }
        .social-links-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .social-icon-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #e2e8f0;
            text-decoration: none;
            transition: transform 0.2s ease, background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
        }
        .social-icon-btn:hover {
            transform: translateY(-2px);
            background: var(--brand-color);
            border-color: var(--brand-color);
            color: #070D0B;
        }
        .social-links-drawer .social-icon-btn {
            background: var(--page-bg);
            border-color: var(--border-color);
            color: var(--text-main);
        }
        .social-links-drawer .social-icon-btn:hover {
            background: var(--brand-color);
            border-color: var(--brand-color);
            color: #070D0B;
        }

        /* ================= 7. COMMAND SEARCH MODAL (Ctrl+K) ================= */
        .search-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(8px);
            z-index: 99999;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding-top: clamp(60px, 15vh, 120px);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.25s ease;
        }
        .search-modal-overlay.open {
            opacity: 1;
            pointer-events: auto;
        }
        .search-modal-box {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            width: 100%;
            max-width: 580px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.4);
            overflow: hidden;
            transform: scale(0.96) translateY(-10px);
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        body.dark-theme .search-modal-box {
            background: #111A17;
            border-color: rgba(255, 255, 255, 0.1);
        }
        .search-modal-overlay.open .search-modal-box {
            transform: scale(1) translateY(0);
        }
        .modal-search-form {
            display: flex;
            align-items: center;
            padding: 16px 20px;
            border-bottom: 1px solid var(--border-color);
            gap: 12px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .modal-search-form:focus-within {
            border-bottom-color: var(--blue-electric, var(--brand-color));
            box-shadow: 0 2px 0 var(--blue-electric, var(--brand-color));
        }
        .modal-search-form input {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            font-size: 16px;
            color: var(--text-main);
            font-weight: 500;
        }
        .modal-search-tags {
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* ================= 8. RESPONSIVE MOBILE DRAWER ================= */
        .mobile-drawer-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(8px);
            z-index: 99990;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }
        .mobile-drawer-overlay.open {
            opacity: 1;
            pointer-events: auto;
        }
        .mobile-drawer {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 85%;
            max-width: 320px;
            background: var(--card-bg);
            border-right: 1px solid var(--border-color);
            z-index: 99995;
            display: flex;
            flex-direction: column;
            transform: translateX(-100%);
            transition: transform 0.32s cubic-bezier(0.16, 1, 0.3, 1);
            overflow-y: auto;
        }
        body.dark-theme .mobile-drawer {
            background: #111A17;
        }
        .mobile-drawer-overlay.open .mobile-drawer {
            transform: translateX(0);
        }

        /* Floating Back to Top Button */
        #backToTopBtn {
            position: fixed;
            bottom: 28px;
            right: 28px;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            color: var(--brand-color);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
            z-index: 900;
            opacity: 0;
            pointer-events: none;
            transform: translateY(14px);
            transition: all 0.25s ease;
        }
        body.dark-theme #backToTopBtn {
            background: #111A17;
            border-color: rgba(255,255,255,0.1);
        }
        #backToTopBtn.visible {
            opacity: 1;
            pointer-events: auto;
            transform: translateY(0);
        }
        #backToTopBtn:hover {
            background: var(--brand-color);
            color: #070D0B;
            box-shadow: 0 10px 28px var(--brand-glow);
        }

        /* Responsive Breakpoints & Mobile Optimization */
        @media(max-width: 1024px) {
            .masthead {
                min-height: 92px;
                padding: 14px 16px;
            }
            .masthead::before {
                display: none;
            }
            .masthead::after,
            body.light-theme .masthead::after {
                width: 52%;
                background-position: 18% center;
                opacity: 0.72;
                -webkit-mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.45) 30%, #000 100%);
                mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.45) 30%, #000 100%);
            }
            body.dark-theme .masthead::after {
                opacity: 0.48;
            }
            .masthead-inner {
                grid-template-columns: 1fr auto;
                gap: 14px;
                padding: 0;
            }
            .masthead-inner::before {
                inset: -14px -16px;
                background: radial-gradient(ellipse 320px 84px at 26% 50%, rgba(255, 255, 255, 0.90) 0%, rgba(255, 255, 255, 0.45) 52%, transparent 100%);
            }
            body.dark-theme .masthead-inner::before {
                background: radial-gradient(ellipse 320px 84px at 26% 50%, rgba(7, 13, 11, 0.86) 0%, rgba(7, 13, 11, 0.44) 52%, transparent 100%);
            }
            .masthead-left {
                display: none;
            }
            .masthead-center {
                min-width: 0;
                align-items: flex-start;
                text-align: left;
                padding-left: clamp(10px, 3.5vw, 22px);
            }
            .tagline-container {
                justify-content: flex-start;
            }
            .tagline-rule:first-child {
                display: none;
            }
            .mobile-menu-btn {
                display: inline-flex;
            }
            .site-nav-bar {
                display: none; /* Handled by mobile drawer & bottom dock */
            }
            .footer-inner {
                grid-template-columns: 1fr 1fr;
            }
            /* Sleek Single-Line Swipeable Trending Topics Bar (Mobile & Tablet) */
            .trending-topics-bar {
                padding: 8px 0 !important;
                background: #FFFFFF;
                border-bottom: 1px solid var(--border-color);
                position: relative;
            }
            body.dark-theme .trending-topics-bar {
                background: #070D0B;
                border-color: rgba(255, 255, 255, 0.08);
            }
            .trending-topics-inner {
                padding: 0 12px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: flex-start !important;
                flex-wrap: nowrap !important;
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
                gap: 8px !important;
            }
            .trending-topics-inner::-webkit-scrollbar {
                display: none;
            }
            .trending-label {
                flex-shrink: 0 !important;
                font-size: 11px !important;
                font-weight: 850 !important;
                color: var(--brand-color);
                background: var(--brand-light);
                border: 1px solid rgba(16, 185, 129, 0.25);
                padding: 4px 10px !important;
                border-radius: 9999px;
                display: inline-flex !important;
                align-items: center;
                gap: 5px;
                white-space: nowrap !important;
                position: sticky;
                left: 0;
                z-index: 3;
                box-shadow: 2px 0 8px rgba(0, 0, 0, 0.04);
            }
            body.dark-theme .trending-label {
                color: var(--blue-accent);
                background: #111A17;
                border-color: rgba(52, 211, 153, 0.35);
                box-shadow: 2px 0 8px rgba(0, 0, 0, 0.3);
            }
            .trending-tag {
                flex-shrink: 0 !important;
                font-size: 11px !important;
                padding: 4px 12px !important;
                white-space: nowrap !important;
                border-radius: 9999px;
                background: var(--page-bg);
                border: 1px solid var(--border-color);
                color: var(--text-main);
                font-weight: 600;
            }
            body.dark-theme .trending-tag {
                background: var(--card-bg);
                border-color: rgba(255, 255, 255, 0.12);
                color: var(--text-main);
            }
        }

        @media(max-width: 768px) {
            body {
                padding-bottom: calc(62px + env(safe-area-inset-bottom, 8px));
            }
            .page-container {
                padding: 16px 12px;
            }
            .top-bar-inner {
                padding: 0 12px;
                height: 38px;
            }
            .breaking-badge {
                font-size: 9.5px;
                padding: 3px 8px;
                letter-spacing: 0.5px;
            }
            .running-bar-wrapper {
                margin-left: 8px;
            }
            .running-bar-item {
                font-size: 11.5px;
                padding: 0 12px;
            }
            .top-bar-right {
                gap: 6px;
            }
            .edition-pill {
                display: none !important;
            }
            .audio-brief-btn {
                display: none !important;
            }
            .lang-btn {
                padding: 3px 8px;
                font-size: 11px;
            }
            .dark-toggle-btn {
                padding: 4px 7px;
            }
            .search-pill-btn {
                width: 42px;
                height: 42px;
                min-width: 42px;
                min-height: 42px;
                padding: 0;
                justify-content: center;
                border-radius: 50%;
            }
            .search-pill-btn .search-label-text,
            .search-pill-btn .kbd-pill {
                display: none;
            }
            #backToTopBtn {
                bottom: calc(74px + env(safe-area-inset-bottom, 8px));
                right: 14px;
                width: 42px;
                height: 42px;
            }
            .portal-toast {
                bottom: calc(76px + env(safe-area-inset-bottom, 8px));
                right: 14px;
                left: 14px;
                max-width: none;
                font-size: 12.5px;
                padding: 11px 16px;
            }
            /* Show Mobile Bottom Dock */
            .mobile-bottom-dock {
                display: flex !important;
            }
        }

        @media(max-width: 640px) {
            .masthead {
                min-height: 82px;
                padding: 10px 14px;
            }
            .masthead::after,
            body.light-theme .masthead::after {
                width: 68%;
                background-position: 10% center;
                opacity: 0.82;
                filter: saturate(1.06) contrast(1.04);
                -webkit-mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.60) 20%, rgba(0, 0, 0, 0.95) 45%, #000 100%);
                mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.60) 20%, rgba(0, 0, 0, 0.95) 45%, #000 100%);
            }
            body.dark-theme .masthead::after {
                opacity: 0.60;
                filter: brightness(0.86) contrast(1.10);
            }
            .masthead-inner {
                padding: 0;
                gap: 10px;
            }
            .masthead-inner::before {
                inset: -10px -14px;
                background: radial-gradient(ellipse 220px 68px at 22% 50%, rgba(255, 255, 255, 0.90) 0%, rgba(255, 255, 255, 0.45) 52%, transparent 100%);
            }
            body.dark-theme .masthead-inner::before {
                background: radial-gradient(ellipse 220px 68px at 22% 50%, rgba(7, 13, 11, 0.88) 0%, rgba(7, 13, 11, 0.44) 52%, transparent 100%);
            }
            .kbd-pill {
                display: none;
            }
            .tagline-container {
                max-width: 280px;
                gap: 8px;
            }
            .brand-logo {
                font-size: clamp(23px, 6.6vw, 28px);
                letter-spacing: 0;
            }
            .brand-logo-dot {
                width: 7px;
                height: 7px;
                bottom: 5px;
            }
            .tagline-text {
                font-size: 10px;
                letter-spacing: 1.5px;
            }
            .footer-inner {
                grid-template-columns: 1fr;
                gap: 28px;
            }
            .site-footer {
                padding: 36px 0 24px;
            }
            .modal-search-box {
                margin: 20px 12px;
                padding: 20px 16px;
                border-radius: 16px;
            }
            .modal-search-input {
                font-size: 15px;
            }
        }

        @media(max-width: 420px) {
            .masthead {
                min-height: 74px;
                padding: 8px 10px 8px 8px;
            }
            .masthead::after,
            body.light-theme .masthead::after {
                display: block;
                width: 72%;
                background-position: 6% center;
                opacity: 0.80;
                filter: saturate(1.06) contrast(1.04);
                -webkit-mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.58) 18%, rgba(0, 0, 0, 0.94) 42%, #000 100%);
                mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.58) 18%, rgba(0, 0, 0, 0.94) 42%, #000 100%);
            }
            body.dark-theme .masthead::after {
                display: block;
                opacity: 0.58;
                filter: brightness(0.86) contrast(1.10);
            }
            .top-bar-inner {
                padding: 0 10px;
            }
            .page-container {
                padding: 12px 10px;
            }
            .masthead-inner {
                padding: 0;
                gap: 8px;
            }
            .masthead-inner::before {
                display: block;
                inset: -8px -10px;
                background: radial-gradient(ellipse 170px 58px at 18% 50%, rgba(255, 255, 255, 0.92) 0%, rgba(255, 255, 255, 0.45) 52%, transparent 100%);
            }
            body.dark-theme .masthead-inner::before {
                display: block;
                background: radial-gradient(ellipse 170px 58px at 18% 50%, rgba(7, 13, 11, 0.88) 0%, rgba(7, 13, 11, 0.44) 52%, transparent 100%);
            }
            .masthead-right {
                gap: 8px;
            }
            .brand-logo {
                font-size: 23px;
            }
            .tagline-container {
                max-width: 255px;
                gap: 6px;
                margin-top: 3px;
            }
            .tagline-text {
                font-size: 9.5px;
                letter-spacing: 1.2px;
            }
            .mobile-bottom-dock .dock-tab-label {
                font-size: 9px;
            }
        }

        /* ================= 10. DOCKED MOBILE APP BAR ================= */
        .mobile-bottom-dock {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: calc(58px + env(safe-area-inset-bottom, 8px));
            padding-bottom: env(safe-area-inset-bottom, 8px);
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-top: 1px solid var(--border-color);
            z-index: 998;
            align-items: center;
            justify-content: space-around;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.25s ease, background-color 0.25s ease;
        }
        body.dark-theme .mobile-bottom-dock {
            background: rgba(7, 13, 11, 0.96);
            border-top-color: rgba(255, 255, 255, 0.1);
            box-shadow: 0 -4px 24px rgba(0, 0, 0, 0.45);
        }
        .dock-tab {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 10px;
            font-weight: 700;
            gap: 2px;
            transition: all 0.18s ease;
            position: relative;
            cursor: pointer;
            background: none;
            border: none;
            padding: 4px 0;
            -webkit-tap-highlight-color: transparent;
        }
        .dock-tab svg {
            transition: transform 0.18s cubic-bezier(0.16, 1, 0.3, 1), stroke 0.18s ease;
        }
        .dock-tab:active svg {
            transform: scale(0.86);
        }
        .dock-tab.active,
        .dock-tab:hover {
            color: var(--brand-color);
        }
        body.dark-theme .dock-tab.active,
        body.dark-theme .dock-tab:hover {
            color: var(--blue-accent);
        }
        .dock-tab.active svg {
            stroke: var(--brand-color);
            transform: translateY(-1px);
        }
        body.dark-theme .dock-tab.active svg {
            stroke: var(--blue-accent);
        }
        .dock-tab-pulse {
            position: absolute;
            top: 5px;
            right: calc(50% - 13px);
            width: 6px;
            height: 6px;
            background: #ef4444;
            border-radius: 50%;
            animation: pulseDot 1.4s infinite;
        }
        .dock-tab-special {
            color: var(--brand-color);
        }
        .dock-tab-special .dock-icon-wrap {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--brand-color) 0%, var(--brand-color) 100%);
            color: #070D0B;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 10px var(--brand-glow);
            margin-top: -6px;
            transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .dock-tab-special .dock-icon-wrap svg {
            stroke: #ffffff;
        }
        .dock-tab-special:active .dock-icon-wrap {
            transform: scale(0.92);
        }

        /* ================= TOAST NOTIFICATION SYSTEM ================= */
        .portal-toast {
            position: fixed;
            bottom: 32px;
            right: 32px;
            background: #111A17;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 12px;
            padding: 13px 22px;
            font-size: 13.5px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.4);
            z-index: 99999;
            transform: translateY(60px) scale(0.95);
            opacity: 0;
            pointer-events: none;
            transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.28s ease;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            max-width: 90vw;
        }
        body.dark-theme .portal-toast {
            background: #111A17;
            border-color: rgba(255, 255, 255, 0.16);
            color: var(--page-bg);
        }
        .portal-toast.show {
            transform: translateY(0) scale(1);
            opacity: 1;
            pointer-events: auto;
        }
        .portal-toast-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #10b981;
            color: #ffffff;
            flex-shrink: 0;
        }
        .portal-toast-icon.error {
            background: #ef4444;
        }
        .portal-toast-icon.info {
            background: var(--brand-color);
        }

        .brand-logo-img { height: 88px; width: 88px; border-radius: 50%; object-fit: cover; display: block; }
        @media (max-width: 768px) { .brand-logo-img { height: 60px; width: 60px; } }
    </style>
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
        $navTags = \Illuminate\Support\Facades\Schema::hasTable('tags') ? \App\Models\Tag::take(7)->get() : collect();
        $currSlug = request('slug', isset($category) ? $category->slug : '');
        $defaultCategories = [
            'national-news' => 'National News',
            'madhya-pradesh' => 'Madhya Pradesh',
            'politics' => 'Politics',
            'crime' => 'Crime',
            'heroes' => 'Heroes',
            'government-schemes' => 'Government Schemes',
            'innovation' => 'Innovation',
            'articles-interviews' => 'Articles & Interviews',
            'social-media' => 'Social Media',
        ];
        $catIcons = [
            'national-news' => '🇮🇳',
            'madhya-pradesh' => '📍',
            'politics' => '🏛️',
            'crime' => '⚖️',
            'heroes' => '✊',
            'government-schemes' => '📜',
            'innovation' => '💡',
            'articles-interviews' => '🎙️',
            'social-media' => '📱',
            'adivasi-news' => '📢',
            'sports' => '🏏',
            'business' => '💼',
            'technology' => '💻',
            'entertainment' => '🎬',
            'health' => '🏥',
            'lifestyle' => '🌱',
            'world' => '🌍',
        ];
    @endphp
    <nav class="site-nav-bar" aria-label="Main Navigation">
        <div class="site-nav-inner">
            <!-- Home -->
            <a href="{{ route('home') }}" class="nav-item-link nav-home-link {{ request()->routeIs('home') ? 'active' : '' }}" aria-label="{{ \App\Helpers\PortalLang::t('nav_home') }}">
                <span>{{ \App\Helpers\PortalLang::t('nav_home') }}</span>
            </a>

            @if($navCategories->isNotEmpty())
                @foreach($navCategories as $catItem)
                    @php
                        $hasSub = (isset($catItem->subCategories) && $catItem->subCategories->where('is_active', true)->isNotEmpty()) || $catItem->slug === 'politics';
                        $isActive = ($currSlug === $catItem->slug);
                        $catName = $catItem->display_name ?? \App\Helpers\PortalLang::categoryName($catItem->slug, $catItem->name);
                    @endphp
                    @if($hasSub)
                        <div class="nav-item-wrap">
                            <a href="{{ route('category.show', $catItem->slug) }}" class="nav-item-link {{ $isActive ? 'active' : '' }}">
                                {{ $catName }}
                                <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                            </a>
                            <div class="nav-dropdown-menu">
                                <a href="{{ route('category.show', $catItem->slug) }}">{{ $catName }}</a>
                                @if($catItem->slug === 'politics')
                                    <a href="{{ route('elections') }}">{{ \App\Helpers\PortalLang::t('nav_live_elections') }}</a>
                                    <a href="{{ route('fact-check') }}">{{ \App\Helpers\PortalLang::t('nav_fact_check_desk') }}</a>
                                @endif
                                @if(isset($catItem->subCategories))
                                    @foreach($catItem->subCategories->where('is_active', true) as $sub)
                                        <a href="{{ route('category.show', $catItem->slug) }}?sub={{ $sub->slug }}">{{ $sub->name }}</a>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    @else
                        <a href="{{ route('category.show', $catItem->slug) }}" class="nav-item-link {{ $isActive ? 'active' : '' }}">
                            {{ $catName }}
                        </a>
                    @endif
                @endforeach
            @else
                @foreach($defaultCategories as $dSlug => $dName)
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
        </div>
    </nav>

    <!-- 4. TRENDING TOPICS PILL BAR -->
    <div class="trending-topics-bar">
        <div class="trending-topics-inner">
            <span class="trending-label">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline></svg>
                {{ \App\Helpers\PortalLang::t('section_trending_now') }}:
            </span>
            @if($navTags->isNotEmpty())
                @foreach($navTags as $navTag)
                    <a href="{{ route('search', ['q' => $navTag->name]) }}" class="trending-tag">#{{ preg_replace('/\s+/', '', $navTag->name) }}</a>
                @endforeach
            @elseif(\App\Helpers\PortalLang::current() === 'hi')
                <a href="{{ route('search', ['q' => 'आदिवासी']) }}" class="trending-tag">#आदिवासी_अधिकार</a>
                <a href="{{ route('search', ['q' => 'मध्य प्रदेश']) }}" class="trending-tag">#मध्यप्रदेश</a>
                <a href="{{ route('search', ['q' => 'शिक्षा']) }}" class="trending-tag">#शिक्षा</a>
                <a href="{{ route('search', ['q' => 'संस्कृति']) }}" class="trending-tag">#जनजातीय_संस्कृति</a>
                <a href="{{ route('search', ['q' => 'स्वास्थ्य']) }}" class="trending-tag">#स्वास्थ्य</a>
                <a href="{{ route('search', ['q' => 'पर्यावरण']) }}" class="trending-tag">#जल_जंगल_जमीन</a>
            @else
                <a href="{{ route('search', ['q' => 'Elections']) }}" class="trending-tag">#Elections2026</a>
                <a href="{{ route('search', ['q' => 'Social Justice']) }}" class="trending-tag">#AdivasiWelfare</a>
                <a href="{{ route('search', ['q' => 'Cricket']) }}" class="trending-tag">#CricketCup</a>
                <a href="{{ route('search', ['q' => 'Technology']) }}" class="trending-tag">#TechInnovations</a>
                <a href="{{ route('search', ['q' => 'Health']) }}" class="trending-tag">#Healthcare</a>
                <a href="{{ route('search', ['q' => 'Environment']) }}" class="trending-tag">#ForestConservation</a>
            @endif
        </div>
    </div>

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
                    <span style="display:inline-block; font-size:11px; padding:5px 10px; background:rgba(255,255,255,0.06); border-radius:6px; color:var(--border-color); border:1px solid rgba(255,255,255,0.08);">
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
                    <li><a href="{{ route('videos') }}">{{ \App\Helpers\PortalLang::t('nav_videos') }}</a></li>
                    <li><a href="{{ route('elections') }}">{{ \App\Helpers\PortalLang::t('nav_live_elections') }}</a></li>
                    <li><a href="{{ route('sports') }}">{{ \App\Helpers\PortalLang::t('nav_live_sports') }}</a></li>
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
                <a href="{{ route('elections') }}" style="padding:11px 14px; border-radius:10px; font-weight:750; font-size:14.5px; color:var(--brand-color); display:flex; align-items:center; gap:8px; background:rgba(225, 6, 0, 0.08);">
                    <span style="width:7px; height:7px; background:var(--brand-color); border-radius:50%; display:inline-block; animation:pulseDot 1.4s infinite;"></span>
                    <span>🗳️ {{ \App\Helpers\PortalLang::t('nav_live_elections') }}</span>
                </a>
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
    </script>

    @stack('scripts')
</body>
</html>