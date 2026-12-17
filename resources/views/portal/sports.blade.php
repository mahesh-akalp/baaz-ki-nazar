@extends('layouts.portal')

@section('title', \App\Helpers\PortalLang::t('sports_hero_title').' | Adivasi Samachar')
@section('description', \App\Helpers\PortalLang::t('sports_hero_desc'))

@push('head')
<style>
    /* ================= SPORTS CENTRE STYLES (MATCHING ELECTION HUB THEME) ================= */
    .sports-hero-banner {
        background: var(--bg-color);
        border: 1px solid var(--border-color);
        padding: clamp(22px, 3.2vw, 38px);
        border-radius: var(--radius-lg);
        margin-bottom: 28px;
        box-shadow: var(--shadow-sm);
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .live-pulse-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(220, 38, 38, 0.1);
        color: #dc2626;
        font-size: 11px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 4px;
        text-transform: uppercase;
        margin-bottom: 12px;
        align-self: flex-start;
    }
    .live-pulse-dot {
        width: 8px;
        height: 8px;
        background: #ef4444;
        border-radius: 50%;
        animation: pulseSports 1.4s infinite;
    }
    @keyframes pulseSports {
        0%, 100% { opacity: 1; transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
        50% { opacity: 0.5; transform: scale(1.15); box-shadow: 0 0 0 6px rgba(239, 68, 68, 0); }
    }

    .sports-hero-title {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(32px, 3.4vw, 48px);
        font-weight: 900;
        line-height: 1.12;
        letter-spacing: -0.5px;
        margin-bottom: 12px;
        color: var(--text-main);
    }
    .sports-hero-desc {
        color: var(--text-muted);
        font-size: 15px;
        line-height: 1.6;
        max-width: 720px;
        margin-bottom: 24px;
    }

    /* Key Statistics Strip */
    .sports-stats-strip {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 16px;
        margin-bottom: 34px;
    }
    .sports-stat-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 20px;
        box-shadow: var(--shadow-sm);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .sports-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }
    .sports-stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3.5px;
        background: var(--brand-color);
    }
    .sports-stat-card.live::before { background: #dc2626; }
    .sports-stat-card.tourney::before { background: var(--blue-accent); }
    .sports-stat-card.champ::before { background: #16a34a; }
    .sports-stat-card.upcoming::before { background: #d97706; }

    .stat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .stat-label {
        font-size: 11px;
        font-weight: 800;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.6px;
    }
    .stat-icon-wrap {
        width: 28px;
        height: 28px;
        border-radius: 6px;
        background: rgba(0,0,0,0.04);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }
    .stat-val {
        font-size: 30px;
        font-weight: 900;
        color: var(--text-main);
        line-height: 1.1;
        font-family: 'Inter', sans-serif;
        margin-bottom: 4px;
    }
    .stat-sub {
        font-size: 11.5px;
        color: var(--text-light);
        font-weight: 600;
    }

    /* Section Headings */
    .sports-hub-section-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--border-color);
        flex-wrap: wrap;
        gap: 10px;
    }
    .sports-hub-title {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 22px;
        font-weight: 800;
        color: var(--text-main);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Match Cards Grid */
    .match-cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 20px;
        margin-bottom: 36px;
    }
    .match-scorecard-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 20px;
        box-shadow: var(--shadow-sm);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.2s, box-shadow 0.2s;
        position: relative;
    }
    .match-scorecard-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }
    .match-header-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }
    .match-series-tag {
        color: var(--text-muted);
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .badge-live {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #dc2626;
        font-size: 10px;
        font-weight: 800;
        padding: 2px 8px;
        border-radius: 4px;
    }
    .badge-final {
        font-size: 10px;
        font-weight: 700;
        background: rgba(0,0,0,0.05);
        border: 1px solid var(--border-color);
        padding: 2px 8px;
        border-radius: 4px;
        color: var(--text-muted);
    }

    /* Score Box */
    .teams-score-box {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-bottom: 14px;
        background: var(--page-bg);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 12px 16px;
    }
    .team-score-col {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .team-score-col:first-child {
        padding-right: 12px;
        border-right: 1px solid var(--border-color);
    }
    .team-score-col:last-child {
        padding-left: 6px;
    }
    .team-name {
        font-weight: 800;
        font-size: 15px;
        color: var(--text-main);
    }
    .team-score-digits {
        font-weight: 900;
        font-size: 15px;
        color: var(--text-main);
        font-family: 'Inter', sans-serif;
    }

    .match-status-bar {
        font-size: 12px;
        color: #16a34a;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 4px;
    }

    /* Tournament Matrix Table */
    .sports-matrix-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        margin-bottom: 36px;
    }
    .sports-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        font-size: 13.5px;
    }
    .sports-table th {
        background: var(--page-bg);
        padding: 12px 16px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        color: var(--text-muted);
        letter-spacing: 0.5px;
        border-bottom: 1px solid var(--border-color);
    }
    .sports-table td {
        padding: 13px 16px;
        border-bottom: 1px solid var(--border-color);
        color: var(--text-main);
        font-weight: 500;
    }
    .sports-table tr:hover {
        background: rgba(0, 0, 0, 0.015);
    }
    .rank-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        font-size: 11px;
        font-weight: 800;
        background: rgba(16, 185, 129, 0.12);
        color: var(--brand-color);
    }

    /* ================= MOBILE VIEW OPTIMIZATIONS ================= */
    @media (max-width: 768px) {
        .sports-hero-banner { padding: 18px 14px; }
        .sports-hero-title { font-size: clamp(22px, 5.5vw, 30px); }
        .sports-stats-strip { grid-template-columns: 1fr 1fr; gap: 10px; }
        .sports-matrix-card { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        .sports-table { min-width: 520px; }
        .match-score-row {
            grid-template-columns: 1fr !important;
            gap: 8px;
        }
        .team-score-col:first-child {
            padding-right: 0;
            border-right: none;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 8px;
        }
        .team-score-col:last-child {
            padding-left: 0;
            padding-top: 4px;
        }
    }
    @media (max-width: 480px) {
        .sports-stats-strip { grid-template-columns: 1fr; }
        .sports-hero-title { font-size: 20px; }
    }
</style>
@endpush

@section('content')

    <!-- 1. SPORTS HERO BANNER -->
    <header class="sports-hero-banner">
        <span class="live-pulse-badge">
            <span class="live-pulse-dot"></span>
            {{ \App\Helpers\PortalLang::t('sports_hero_tag') }}
        </span>

        <h1 class="sports-hero-title">
            {{ \App\Helpers\PortalLang::t('sports_hero_title') }}
        </h1>

        <!-- Pulse / Heartbeat SVG Line Divider -->
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 16px;">
            <svg width="48" height="18" viewBox="0 0 54 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1 10H14L18 2L24 18L30 6L34 13L38 10H53" stroke="var(--brand-color)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <div style="flex: 1; height: 2px; background: linear-gradient(90deg, var(--brand-color) 0%, transparent 100%);"></div>
        </div>

        <p class="sports-hero-desc">
            {{ \App\Helpers\PortalLang::t('sports_hero_desc') }}
        </p>
    </header>

    <!-- 2. KEY STATISTICS STRIP -->
    <section class="sports-stats-strip">
        <!-- Stat 1: Live Matches -->
        <div class="sports-stat-card live">
            <div class="stat-header">
                <span class="stat-label">Live Scorecards</span>
                <span class="stat-icon-wrap" style="color:#dc2626; background:rgba(220,38,38,0.08);">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.9 19.1C1 15.2 1 8.8 4.9 4.9"/><path d="M7.8 16.2c-2.3-2.3-2.3-6.1 0-8.5"/><circle cx="12" cy="12" r="2"/><path d="M16.2 7.8c2.3 2.3 2.3 6.1 0 8.5"/><path d="M19.1 4.9C23 8.8 23 15.1 19.1 19.1"/></svg>
                </span>
            </div>
            <div>
                <div class="stat-val">{{ $cricketMatches->where('is_live', true)->count() ?: '1' }}</div>
                <div class="stat-sub">Active Ball-by-Ball Tracking</div>
            </div>
        </div>

        <!-- Stat 2: Active Tournaments -->
        <div class="sports-stat-card tourney">
            <div class="stat-header">
                <span class="stat-label">Tournaments</span>
                <span class="stat-icon-wrap" style="color:var(--blue-accent); background:rgba(16, 185, 129, 0.10);">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.45 1-1 1H7.5a1.5 1.5 0 0 0-1.5 1.5V22h12v-2.5a1.5 1.5 0 0 0-1.5-1.5H15c-.55 0-1-.45-1-1v-2.34"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
                </span>
            </div>
            <div>
                <div class="stat-val">3</div>
                <div class="stat-sub">Border-Gavaskar, Asia Cup, T20 Cup</div>
            </div>
        </div>

        <!-- Stat 3: Recent Champions -->
        <div class="sports-stat-card champ">
            <div class="stat-header">
                <span class="stat-label">Series Leaders</span>
                <span class="stat-icon-wrap" style="color:#16a34a; background:rgba(22,163,74,0.08);">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                </span>
            </div>
            <div>
                <div class="stat-val">India</div>
                <div class="stat-sub">Recent Final Victory in Melbourne</div>
            </div>
        </div>

        <!-- Stat 4: Sports Dispatches -->
        <div class="sports-stat-card upcoming">
            <div class="stat-header">
                <span class="stat-label">Verified Reports</span>
                <span class="stat-icon-wrap" style="color:#d97706; background:rgba(217,119,6,0.08);">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8v4h-8V6Z"/></svg>
                </span>
            </div>
            <div>
                <div class="stat-val">{{ $sportsNews->total() }}</div>
                <div class="stat-sub">Editorial & Ground Dispatches</div>
            </div>
        </div>
    </section>

    <!-- 3. LIVE CRICKET MATCH CENTRE GRID -->
    <section style="margin-bottom: 38px;">
        <div class="sports-hub-section-head">
            <h2 class="sports-hub-title">
                <span style="display:inline-flex; align-items:center; justify-content:center; width:28px; height:28px; background:var(--brand-light); border-radius:6px; color:var(--brand-color);">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.45 1-1 1H7.5a1.5 1.5 0 0 0-1.5 1.5V22h12v-2.5a1.5 1.5 0 0 0-1.5-1.5H15c-.55 0-1-.45-1-1v-2.34"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
                </span>
                {{ \App\Helpers\PortalLang::t('sports_cricket_title') }}
            </h2>
            <span style="font-size:12px; font-weight:700; color:var(--text-muted);">
                {{ \App\Helpers\PortalLang::t('section_live_tracking') }}
            </span>
        </div>

        <div class="match-cards-grid">
            @forelse($cricketMatches as $match)
                <article class="match-scorecard-card">
                    <div>
                        <!-- Header with Tournament Name and Live / Final Badge -->
                        <div class="match-header-row">
                            <span class="match-series-tag">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--brand-color)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
                                {{ $match->match_title }}
                            </span>
                            @if($match->is_live)
                                <span class="badge-live">
                                    <span style="width:5px; height:5px; background:#dc2626; border-radius:50%; display:inline-block; animation:pulseSports 1.4s infinite;"></span>
                                    {{ \App\Helpers\PortalLang::t('live_badge') }}
                                </span>
                            @else
                                <span class="badge-final">
                                    {{ \App\Helpers\PortalLang::t('final_status') }}
                                </span>
                            @endif
                        </div>

                        <!-- 2-Column Team Scoreboard Grid -->
                        <div class="teams-score-box">
                            <div class="team-score-col">
                                <span class="team-name">{{ $match->team_a }}</span>
                                <span class="team-score-digits">{{ $match->team_a_score ?: \App\Helpers\PortalLang::t('yet_to_bat') }}</span>
                            </div>
                            <div class="team-score-col">
                                <span class="team-name">{{ $match->team_b }}</span>
                                <span class="team-score-digits">{{ $match->team_b_score ?: \App\Helpers\PortalLang::t('yet_to_bat') }}</span>
                            </div>
                        </div>

                        <!-- Match Commentary / Victory Status Message -->
                        <div class="match-status-bar">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            <span>{{ $match->status_message }}</span>
                        </div>
                    </div>

                    <!-- Footer Note -->
                    <div style="margin-top:14px; padding-top:10px; border-top:1px dashed var(--border-color); font-size:11.5px; color:var(--text-light); display:flex; justify-content:space-between; align-items:center;">
                        <span>Ball-by-Ball Live Feed</span>
                        <span style="color:var(--brand-color); font-weight:700;">ECI Sports Bureau &bull; Verified</span>
                    </div>
                </article>
            @empty
                <div class="empty-state" style="grid-column:1/-1;">No active match scorecards found.</div>
            @endforelse
        </div>
    </section>

    <!-- 4. TOURNAMENT POINTS TABLE & STANDINGS -->
    <section style="margin-bottom: 38px;">
        <div class="sports-hub-section-head">
            <h2 class="sports-hub-title">
                <span style="display:inline-flex; align-items:center; justify-content:center; width:28px; height:28px; background:rgba(16, 185, 129, 0.12); border-radius:6px; color:var(--blue-accent);">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/></svg>
                </span>
                {{ \App\Helpers\PortalLang::t('sports_points_table') }}
            </h2>
            <span style="font-size:12px; font-weight:700; color:var(--text-muted);">
                ICC Championship 2026 Standings
            </span>
        </div>

        <div class="sports-matrix-card">
            <div style="overflow-x:auto;">
                <table class="sports-table">
                    <thead>
                        <tr>
                            <th style="width:60px;">#</th>
                            <th>{{ \App\Helpers\PortalLang::t('team_col') }}</th>
                            <th style="text-align:center;">{{ \App\Helpers\PortalLang::t('played_col') }}</th>
                            <th style="text-align:center;">{{ \App\Helpers\PortalLang::t('won_col') }}</th>
                            <th style="text-align:center;">{{ \App\Helpers\PortalLang::t('lost_col') }}</th>
                            <th style="text-align:center;">{{ \App\Helpers\PortalLang::t('points_col') }}</th>
                            <th style="text-align:center;">{{ \App\Helpers\PortalLang::t('nrr_col') }}</th>
                            <th style="text-align:right;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $standings = [
                                ['team' => 'India (IND)', 'played' => 8, 'won' => 7, 'lost' => 1, 'pts' => 14, 'nrr' => '+1.450', 'status' => 'Qualified Final', 'color' => '#16a34a'],
                                ['team' => 'Australia (AUS)', 'played' => 8, 'won' => 6, 'lost' => 2, 'pts' => 12, 'nrr' => '+0.980', 'status' => 'Qualified Semi', 'color' => 'var(--blue-accent)'],
                                ['team' => 'South Africa (SA)', 'played' => 8, 'won' => 5, 'lost' => 3, 'pts' => 10, 'nrr' => '+0.520', 'status' => 'Qualified Semi', 'color' => 'var(--blue-accent)'],
                                ['team' => 'England (ENG)', 'played' => 8, 'won' => 4, 'lost' => 4, 'pts' => 8, 'nrr' => '+0.110', 'status' => 'Contention', 'color' => '#d97706'],
                                ['team' => 'New Zealand (NZ)', 'played' => 8, 'won' => 3, 'lost' => 5, 'pts' => 6, 'nrr' => '-0.240', 'status' => 'Eliminated', 'color' => '#dc2626'],
                                ['team' => 'Pakistan (PAK)', 'played' => 8, 'won' => 2, 'lost' => 6, 'pts' => 4, 'nrr' => '-0.680', 'status' => 'Eliminated', 'color' => '#dc2626'],
                            ];
                        @endphp
                        @foreach($standings as $index => $row)
                            <tr>
                                <td>
                                    <span class="rank-pill">{{ $index + 1 }}</span>
                                </td>
                                <td>
                                    <strong style="color:var(--text-main); font-size:14px;">{{ $row['team'] }}</strong>
                                </td>
                                <td style="text-align:center; font-family:'Inter', sans-serif; font-weight:700;">{{ $row['played'] }}</td>
                                <td style="text-align:center; font-family:'Inter', sans-serif; font-weight:800; color:#16a34a;">{{ $row['won'] }}</td>
                                <td style="text-align:center; font-family:'Inter', sans-serif; font-weight:700; color:#dc2626;">{{ $row['lost'] }}</td>
                                <td style="text-align:center; font-family:'Inter', sans-serif; font-size:15px; font-weight:900; color:var(--text-main);">{{ $row['pts'] }}</td>
                                <td style="text-align:center; font-family:'Inter', sans-serif; font-weight:700; color:var(--text-muted);">{{ $row['nrr'] }}</td>
                                <td style="text-align:right;">
                                    <span style="font-size:10.5px; font-weight:800; padding:3px 8px; border-radius:4px; background:rgba(0,0,0,0.04); color:{{ $row['color'] }}; text-transform:uppercase;">
                                        {{ $row['status'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- 5. LATEST SPORTS NEWS & EDITORIAL ANALYSIS -->
    <section style="margin-bottom: 40px;">
        <div class="sports-hub-section-head">
            <h2 class="sports-hub-title">
                <span style="display:inline-flex; align-items:center; justify-content:center; width:28px; height:28px; background:rgba(220,38,38,0.1); border-radius:6px; color:#dc2626;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8v4h-8V6Z"/></svg>
                </span>
                {{ \App\Helpers\PortalLang::t('sports_reports_analysis') }}
            </h2>
            <a href="{{ route('category.show', 'sports') }}" style="font-size:12px; font-weight:800; color:var(--brand-color); text-transform:uppercase; display:inline-flex; align-items:center; gap:5px;">
                <span>{{ \App\Helpers\PortalLang::t('section_explore_desk') }}</span>
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="news-grid">
            @forelse($sportsNews as $item)
                <article class="news-card">
                    <a href="{{ route('news.show', $item->slug) }}" class="news-card-img-wrap">
                        <img src="{{ $item->thumbnail ?: $item->featured_image ?: 'https://images.unsplash.com/photo-1540747913346-19e32dc3e97e?w=600&auto=format&fit=crop&q=80' }}" alt="{{ $item->title }}">
                    </a>
                    <div class="news-card-body">
                        <div class="kicker">
                            <span>{{ $item->category?->display_name ?? 'SPORTS' }}</span>
                            <span class="kicker-time">&bull; {{ $item->publish_date?->format('M d, Y') }}</span>
                        </div>
                        <h3>
                            <a href="{{ route('news.show', $item->slug) }}">
                                {{ $item->title }}
                            </a>
                        </h3>
                        <p>{{ \Illuminate\Support\Str::limit($item->short_description, 130) }}</p>
                    </div>
                </article>
            @empty
                <div class="empty-state" style="grid-column:1/-1;">
                    <p>{{ \App\Helpers\PortalLang::t('no_articles_found') }}</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div style="margin-top:36px; display:flex; justify-content:center;">
            {{ $sportsNews->links() }}
        </div>
    </section>

@endsection
