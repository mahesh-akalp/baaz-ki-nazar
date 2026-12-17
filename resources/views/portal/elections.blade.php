@extends('layouts.portal')

@section('title', 'General Elections 2026: Live Seat Tally & Battleground Tracker | Adivasi Samachar')
@section('description', 'Live seat tally, party standings, declared results, VIP candidate races, and verified election coverage from Adivasi Samachar.')

@push('head')
<style>
    /* ================= ELECTION CENTRE STYLES ================= */
    .election-hero-banner {
        background: var(--bg-color);
        border: 1px solid var(--border-color);
        padding: clamp(20px, 3vw, 36px);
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
    }
    .live-pulse-dot {
        width: 8px;
        height: 8px;
        background: #ef4444;
        border-radius: 50%;
        animation: pulseElection 1.4s infinite;
    }
    @keyframes pulseElection {
        0%, 100% { opacity: 1; transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
        50% { opacity: 0.5; transform: scale(1.15); box-shadow: 0 0 0 6px rgba(239, 68, 68, 0); }
    }

    .election-hero-title {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: clamp(32px, 3.4vw, 48px);
        font-weight: 900;
        line-height: 1.12;
        letter-spacing: -0.5px;
        margin-bottom: 12px;
        color: var(--text-main);
    }
    .election-hero-desc {
        color: var(--text-muted);
        font-size: 15px;
        line-height: 1.6;
        max-width: 680px;
        margin-bottom: 24px;
    }

    /* Halfway / Majority Benchmark Bar */
    .majority-gauge-card {
        background: rgba(7, 13, 11, 0.65);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: var(--radius-md);
        padding: 20px 24px;
        margin-top: 20px;
    }
    .majority-gauge-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 12px;
    }
    .majority-gauge-track {
        position: relative;
        height: 28px;
        background: var(--card-bg);
        border-radius: 8px;
        overflow: visible;
        display: flex;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.3);
    }
    .gauge-segment {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.5px;
        transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
        white-space: nowrap;
    }
    .gauge-needle-marker {
        position: absolute;
        top: -8px;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: 3px;
        background: #ffffff;
        box-shadow: 0 0 10px rgba(255, 255, 255, 0.9);
        z-index: 10;
    }
    .gauge-needle-label {
        position: absolute;
        top: -24px;
        left: 50%;
        transform: translateX(-50%);
        background: #ffffff;
        color: #070D0B;
        font-size: 10px;
        font-weight: 900;
        padding: 2px 7px;
        border-radius: 4px;
        white-space: nowrap;
        box-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }

    /* Key Statistics Pill Grid */
    .election-stats-strip {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 16px;
        margin-bottom: 34px;
    }
    .election-stat-card {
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
    .election-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }
    .election-stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3.5px;
        background: var(--brand-color);
    }
    .election-stat-card.BJP::before { background: #f97316; }
    .election-stat-card.INC::before { background: #0284c7; }
    .election-stat-card.others::before { background: var(--text-muted); }
    .election-stat-card.confirmed::before { background: #10b981; }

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
        width: 26px;
        height: 26px;
        border-radius: 6px;
        background: rgba(0,0,0,0.04);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
    }
    .stat-val {
        font-size: 32px;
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

    /* Interactive Alliance Board */
    .alliance-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 20px;
        margin-bottom: 36px;
    }
    .alliance-box {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 22px;
        box-shadow: var(--shadow-sm);
        position: relative;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .alliance-box:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }
    .alliance-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--border-color);
    }
    .alliance-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 900;
        padding: 4px 12px;
        border-radius: 6px;
        color: #070D0B;
    }
    .alliance-total {
        font-size: 36px;
        font-weight: 900;
        line-height: 1;
        color: var(--text-main);
    }
    .alliance-progress {
        height: 10px;
        background: var(--page-bg);
        border-radius: 9999px;
        overflow: hidden;
        margin: 14px 0 8px;
        border: 1px solid var(--border-color);
    }
    .alliance-progress-fill {
        height: 100%;
        border-radius: 9999px;
    }

    /* VIP Candidate Cards */
    .vip-cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 18px;
        margin-bottom: 36px;
    }
    .vip-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 18px 20px;
        box-shadow: var(--shadow-sm);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 12px;
    }
    .vip-badge {
        font-size: 11px;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 4px;
        text-transform: uppercase;
    }

    /* State Matrix Table */
    .state-matrix-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        margin-bottom: 36px;
    }
    .matrix-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        font-size: 13.5px;
    }
    .matrix-table th {
        background: var(--page-bg);
        color: var(--text-muted);
        font-weight: 800;
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        padding: 14px 18px;
        border-bottom: 1px solid var(--border-color);
    }
    .matrix-table td {
        padding: 14px 18px;
        border-bottom: 1px solid var(--border-color);
        color: var(--text-main);
    }
    .matrix-table tr:last-child td {
        border-bottom: none;
    }
    .matrix-table tr:hover td {
        background: rgba(16, 185, 129, 0.06);
    }

    /* Verified ECI Source Bar */
    .eci-source-bar {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 12px 20px;
        margin-bottom: 28px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        font-size: 12.5px;
        box-shadow: var(--shadow-sm);
    }
    .eci-source-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(16, 185, 129, 0.1);
        color: #059669;
        font-weight: 800;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 4px 10px;
        border-radius: 6px;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }
    .eci-pulse-dot {
        width: 7px;
        height: 7px;
        background: #10b981;
        border-radius: 50%;
        animation: pulseEci 1.4s infinite;
    }
    @keyframes pulseEci {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.4; transform: scale(1.2); }
    }
    .eci-sync-meta {
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .eci-auto-countdown {
        font-weight: 700;
        color: var(--brand-color);
    }
    .refresh-btn {
        background: var(--page-bg);
        border: 1px solid var(--border-color);
        color: var(--text-main);
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
    }
    .refresh-btn:hover {
        background: var(--brand-color);
        color: #070D0B;
        border-color: var(--brand-color);
    }

    /* Upcoming Elections Schedule Cards */
    .upcoming-schedule-strip {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 16px;
        margin-bottom: 34px;
    }
    .upcoming-sched-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 16px 18px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 8px;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
    }
    .upcoming-sched-card:hover {
        transform: translateY(-2px);
        border-color: var(--brand-color);
        box-shadow: var(--shadow-md);
    }
    .sched-top-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .sched-when {
        font-size: 11px;
        font-weight: 800;
        color: var(--brand-color);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .sched-status-chip {
        font-size: 9.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        padding: 2px 7px;
        border-radius: 4px;
        border: 1px solid var(--border-color);
        background: var(--page-bg);
        color: var(--text-muted);
    }
    .sched-status-chip.battleground {
        background: #fef2f2;
        border-color: #fecaca;
        color: #dc2626;
    }
    .sched-status-chip.high-stakes {
        background: #fffbeb;
        border-color: #fde68a;
        color: #d97706;
    }
    .sched-name {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 18px;
        font-weight: 800;
        color: var(--text-main);
        margin: 2px 0 4px;
    }
    .sched-meta-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 10px;
        border-top: 1px solid var(--border-color);
        font-size: 12px;
        gap: 6px;
    }
    .sched-seats-count {
        color: var(--text-muted);
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .sched-incumbent-tag {
        font-size: 10.5px;
        font-weight: 700;
        color: var(--text-main);
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    /* Contests to Watch Grid */
    .contests-watch-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 20px;
        margin-bottom: 36px;
    }
    .contest-watch-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 22px;
        box-shadow: var(--shadow-sm);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .contest-watch-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }
    .contest-top-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .contest-state-chip {
        font-size: 12px;
        font-weight: 800;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .contest-badge-pill {
        font-size: 11px;
        font-weight: 800;
        padding: 3px 10px;
        border-radius: 9999px;
    }
    .contest-title-h3 {
        font-size: 18px;
        font-weight: 900;
        color: var(--text-main);
        margin-bottom: 8px;
    }
    .contest-summary-p {
        font-size: 13.5px;
        line-height: 1.6;
        color: var(--text-muted);
        margin-bottom: 18px;
    }
    .contest-parties-bar {
        display: flex;
        flex-direction: column;
        gap: 8px;
        background: var(--page-bg);
        padding: 12px 14px;
        border-radius: 6px;
        border: 1px solid var(--border-color);
    }
    .contest-footer-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px dashed var(--border-color);
        font-size: 12px;
        color: var(--text-muted);
    }

    @media (max-width: 768px) {
        .election-hero-banner { padding: 18px 14px; }
        .election-hero-title { font-size: clamp(22px, 5.5vw, 30px); }
        .election-stats-strip { grid-template-columns: 1fr 1fr; gap: 10px; }
        .matrix-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        .matrix-table th, .matrix-table td { padding: 10px 10px; font-size: 12px; }
        .party-grid-two, .battleground-cards-grid, .contest-watch-grid, .election-state-grid {
            grid-template-columns: 1fr !important;
            gap: 14px;
        }
        .party-standing-row {
            grid-template-columns: 1fr auto !important;
            gap: 10px;
        }
        .party-standing-bar-col {
            grid-column: 1 / -1;
            order: 3;
        }
    }
    @media (max-width: 480px) {
        .election-stats-strip { grid-template-columns: 1fr; }
        .election-hero-title { font-size: 20px; }
    }
</style>
@endpush

@section('content')

    <!-- ================= 1. HERO LIVE ELECTION DESK ================= -->
    <section class="election-hero-banner">
        <div style="position:relative; z-index:2;">
            <div class="live-pulse-badge">
                <span class="live-pulse-dot"></span>
                <span>Live Counting Centre 2026</span>
            </div>

            <h1 class="election-hero-title">
                General Elections 2026<br>Live Seat Tally & Battleground Matrix
            </h1>
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 18px;">
                <svg width="48" height="18" viewBox="0 0 54 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1 10H14L18 2L24 18L30 6L34 13L38 10H53" stroke="#dc2626" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <div style="flex: 1; height: 2px; background: linear-gradient(90deg, #dc2626 0%, transparent 100%);"></div>
            </div>
            <p class="election-hero-desc">
                Real-time election coverage from our national editorial desk. Verified constituency results, alliance leads, halfway mark tracking, and ground reporting across 543 Lok Sabha seats.
            </p>

            <!-- Majority Benchmark Visual Gauge -->
            @php
                $BJPSharePct = $totalSeats > 0 ? round(($BJPTotal / $totalSeats) * 100, 1) : 0;
                $INCSharePct = $totalSeats > 0 ? round(($INCTotal / $totalSeats) * 100, 1) : 0;
                $othersSharePct = $totalSeats > 0 ? round(($othersTotal / $totalSeats) * 100, 1) : 0;
                $calledTotal = $BJPTotal + $INCTotal + $othersTotal;
                $declaredConfirmed = $BJPWon + $INCWon + $othersWon;
            @endphp

            <div class="majority-gauge-card">
                <div class="majority-gauge-header">
                    <div>
                        <span style="font-size:12px; font-weight:800; color:#F8FAFC; text-transform:uppercase; letter-spacing:0.5px;">
                            Halfway Mark Tracker
                        </span>
                        <div style="font-size:13px; color:#8FA39B;">
                            Target for Absolute Majority: <strong>{{ $majorityMark }} Seats</strong>
                        </div>
                    </div>
                    <div style="display:flex; align-items:center; gap:16px; font-size:12px;">
                        <span style="display:inline-flex; align-items:center; gap:6px; color:#fed7aa;">
                            <span style="width:10px; height:10px; background:#f97316; border-radius:2px;"></span> BJP ({{ $BJPTotal }})
                        </span>
                        <span style="display:inline-flex; align-items:center; gap:6px; color:#bae6fd;">
                            <span style="width:10px; height:10px; background:#0284c7; border-radius:2px;"></span> INC ({{ $INCTotal }})
                        </span>
                        <span style="display:inline-flex; align-items:center; gap:6px; color:#cbd5e1;">
                            <span style="width:10px; height:10px; background:var(--text-muted); border-radius:2px;"></span> Others ({{ $othersTotal }})
                        </span>
                    </div>
                </div>

                <div class="majority-gauge-track">
                    <div class="gauge-needle-marker">
                        <span class="gauge-needle-label">272 Majority</span>
                    </div>
                    <div class="gauge-segment" style="width:{{ $BJPSharePct }}%; background:#f97316;" title="BJP: {{ $BJPTotal }} seats">
                        @if($BJPSharePct > 8) BJP {{ $BJPTotal }} @endif
                    </div>
                    <div class="gauge-segment" style="width:{{ $INCSharePct }}%; background:#0284c7;" title="INC: {{ $INCTotal }} seats">
                        @if($INCSharePct > 8) INC {{ $INCTotal }} @endif
                    </div>
                    <div class="gauge-segment" style="width:{{ $othersSharePct }}%; background:var(--text-muted);" title="Others: {{ $othersTotal }} seats">
                        @if($othersSharePct > 8) Others {{ $othersTotal }} @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 2. VERIFIED ECI SOURCE & LIVE AUTO-REFRESH BAR ================= -->
    <div class="eci-source-bar">
        <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
            <span class="eci-source-badge">
                <span class="eci-pulse-dot"></span>
                <span>Source: Election Commission of India</span>
            </span>
            <span class="eci-sync-meta">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                <span>Official ECI Returns & Leads Synced</span>
                <span>•</span>
                <span>Updated <strong>{{ now()->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') }} IST</strong></span>
            </span>
        </div>
        <div style="display:flex; align-items:center; gap:12px;">
            <span class="eci-sync-meta" style="font-size:11.5px;">
                Auto-syncing in <span class="eci-auto-countdown" id="eciCountdown">60s</span>
            </span>
            <button type="button" class="refresh-btn" onclick="window.location.reload();" title="Refresh election returns">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>
                <span>Refresh Tally</span>
            </button>
        </div>
    </div>

    <!-- ================= UPCOMING ELECTIONS SCHEDULE TRACKER ================= -->
    <section style="margin-bottom:34px;">
        <div class="section-head brand-accent" style="margin-top:10px; margin-bottom:16px;">
            <div style="display:flex; justify-content:space-between; align-items:flex-end; width:100%; flex-wrap:wrap; gap:8px;">
                <div>
                    <span style="font-size:11px; font-weight:800; color:var(--brand-color); text-transform:uppercase; letter-spacing:0.5px; display:inline-flex; align-items:center; gap:5px; margin-bottom:2px;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                        Election Commission of India Calendar
                    </span>
                    <h2 style="margin:0;">Upcoming Assembly Elections Schedule</h2>
                </div>
                <span style="font-size:12px; color:var(--text-muted); font-weight:600;">Next State Cycles Due Across India</span>
            </div>
        </div>

        <div class="upcoming-schedule-strip">
            @foreach($upcomingElections as $sched)
                @php
                    $statusSlug = strtolower(str_replace(' ', '-', $sched['status'] ?? 'scheduled'));
                    $rulingColor = $sched['current_ruling'] === 'BJP' ? '#f97316' : ($sched['current_ruling'] === 'INC' ? '#0284c7' : ($sched['current_ruling'] === 'AAP' ? '#10b981' : 'var(--text-muted)'));
                @endphp
                <div class="upcoming-sched-card">
                    <div>
                        <div class="sched-top-row">
                            <span class="sched-when">{{ $sched['month_year'] }}</span>
                            <span class="sched-status-chip {{ $statusSlug }}">
                                {{ $sched['status'] ?? 'Scheduled' }}
                            </span>
                        </div>
                        <h4 class="sched-name">{{ $sched['state'] }}</h4>
                    </div>
                    <div class="sched-meta-row">
                        <span class="sched-seats-count">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2z"></path></svg>
                            <strong>{{ $sched['seats'] }}</strong> Seats
                        </span>
                        <span class="sched-incumbent-tag">
                            <span style="width:6px; height:6px; border-radius:50%; background: {{ $rulingColor }}; display:inline-block;"></span>
                            {{ $sched['current_ruling'] }} Incumbent
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- ================= 3. KEY METRICS STAT STRIP ================= -->
    <div class="election-stats-strip">
        <div class="election-stat-card">
            <div class="stat-header">
                <span class="stat-label">Total Lok Sabha</span>
                <span class="stat-icon-wrap" style="color:var(--brand-color); background:rgba(156,73,34,0.08);">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="2" x2="22" y1="22" y2="22"/><line x1="4" x2="20" y1="2" y2="2"/><path d="m2 7 10-5 10 5"/><path d="M4 7v15"/><path d="M9 7v15"/><path d="M15 7v15"/><path d="M20 7v15"/></svg>
                </span>
            </div>
            <div>
                <div class="stat-val">{{ number_format($totalSeats) }}</div>
                <div class="stat-sub">543 Elected Constituencies</div>
            </div>
        </div>

        <div class="election-stat-card BJP">
            <div class="stat-header">
                <span class="stat-label">BJP Alliance</span>
                <span class="stat-icon-wrap" style="background:rgba(249, 115, 22, 0.1); color:#f97316;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" x2="4" y1="22" y2="15"/></svg>
                </span>
            </div>
            <div>
                <div class="stat-val" style="color:#f97316;">{{ $BJPTotal }}</div>
                <div class="stat-sub"><strong>{{ $BJPWon }}</strong> Won &bull; <strong>{{ $BJPLead }}</strong> Leading</div>
            </div>
        </div>

        <div class="election-stat-card INC">
            <div class="stat-header">
                <span class="stat-label">INC Alliance</span>
                <span class="stat-icon-wrap" style="background:rgba(2, 132, 199, 0.1); color:#0284c7;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 11V6a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v0"/><path d="M14 10V4a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v2"/><path d="M10 10.5V6a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v8"/><path d="M18 8a2 2 0 1 1 4 0v6a8 8 0 0 1-8 8h-2c-2.8 0-4.5-.86-5.99-2.34l-3.6-3.6a2 2 0 0 1 2.83-2.82L7 15"/></svg>
                </span>
            </div>
            <div>
                <div class="stat-val" style="color:#0284c7;">{{ $INCTotal }}</div>
                <div class="stat-sub"><strong>{{ $INCWon }}</strong> Won &bull; <strong>{{ $INCLead }}</strong> Leading</div>
            </div>
        </div>

        <div class="election-stat-card others">
            <div class="stat-header">
                <span class="stat-label">Regional / Others</span>
                <span class="stat-icon-wrap" style="background:rgba(143, 163, 155, 0.12); color:var(--text-muted);">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </span>
            </div>
            <div>
                <div class="stat-val" style="color:var(--text-muted);">{{ $othersTotal }}</div>
                <div class="stat-sub"><strong>{{ $othersWon }}</strong> Won &bull; <strong>{{ $othersLead }}</strong> Leading</div>
            </div>
        </div>

        <div class="election-stat-card confirmed">
            <div class="stat-header">
                <span class="stat-label">Results Confirmed</span>
                <span class="stat-icon-wrap" style="background:rgba(16, 185, 129, 0.1); color:#10b981;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </span>
            </div>
            <div>
                <div class="stat-val" style="color:#10b981;">{{ $declaredConfirmed }}</div>
                <div class="stat-sub">Official Wins Declared</div>
            </div>
        </div>
    </div>

    <!-- ================= 4. ALLIANCE BATTLEGROUND CARDS ================= -->
    <div class="section-head brand-accent" style="margin-top:10px; margin-bottom:20px;">
        <h2>Alliance Positions & Seat Share</h2>
    </div>

    <div class="alliance-grid">
        <!-- BJP Box -->
        <div class="alliance-box">
            <div class="alliance-header">
                <span class="alliance-badge" style="background:#f97316;">
                    BJP (National Democratic Alliance)
                </span>
                <span style="font-size:12px; font-weight:700; color:var(--text-muted);">
                    Lead Coalition
                </span>
            </div>
            <div style="display:flex; justify-content:space-between; align-items:flex-end;">
                <div>
                    <span style="font-size:12px; color:var(--text-muted); font-weight:700; text-transform:uppercase;">Seats Won + Leading</span>
                    <div class="alliance-total" style="color:#f97316;">{{ $BJPTotal }}</div>
                </div>
                <div style="text-align:right; font-size:12.5px; color:var(--text-muted);">
                    <div><strong>{{ $BJPWon }}</strong> Confirmed Wins</div>
                    <div><strong>{{ $BJPLead }}</strong> Leads in Progress</div>
                </div>
            </div>
            <div class="alliance-progress">
                <div class="alliance-progress-fill" style="width:{{ $BJPSharePct }}%; background:#f97316;"></div>
            </div>
            <div style="display:flex; justify-content:space-between; font-size:11.5px; color:var(--text-light);">
                <span>{{ $BJPSharePct }}% of total House</span>
                <span>Major: BJP, TDP, JD(U), SHS</span>
            </div>
        </div>

        <!-- INC Box -->
        <div class="alliance-box">
            <div class="alliance-header">
                <span class="alliance-badge" style="background:#0284c7;">
                    INC (INCn National Developmental Inclusive Alliance)
                </span>
                <span style="font-size:12px; font-weight:700; color:var(--text-muted);">
                    Opposition Front
                </span>
            </div>
            <div style="display:flex; justify-content:space-between; align-items:flex-end;">
                <div>
                    <span style="font-size:12px; color:var(--text-muted); font-weight:700; text-transform:uppercase;">Seats Won + Leading</span>
                    <div class="alliance-total" style="color:#0284c7;">{{ $INCTotal }}</div>
                </div>
                <div style="text-align:right; font-size:12.5px; color:var(--text-muted);">
                    <div><strong>{{ $INCWon }}</strong> Confirmed Wins</div>
                    <div><strong>{{ $INCLead }}</strong> Leads in Progress</div>
                </div>
            </div>
            <div class="alliance-progress">
                <div class="alliance-progress-fill" style="width:{{ $INCSharePct }}%; background:#0284c7;"></div>
            </div>
            <div style="display:flex; justify-content:space-between; font-size:11.5px; color:var(--text-light);">
                <span>{{ $INCSharePct }}% of total House</span>
                <span>Major: INC, SP, AITC, DMK, AAP</span>
            </div>
        </div>

        <!-- Others Box -->
        <div class="alliance-box">
            <div class="alliance-header">
                <span class="alliance-badge" style="background:var(--text-muted);">
                    Others (Regional Parties & Independents)
                </span>
                <span style="font-size:12px; font-weight:700; color:var(--text-muted);">
                    Unallied Fronts
                </span>
            </div>
            <div style="display:flex; justify-content:space-between; align-items:flex-end;">
                <div>
                    <span style="font-size:12px; color:var(--text-muted); font-weight:700; text-transform:uppercase;">Seats Won + Leading</span>
                    <div class="alliance-total" style="color:var(--text-muted);">{{ $othersTotal }}</div>
                </div>
                <div style="text-align:right; font-size:12.5px; color:var(--text-muted);">
                    <div><strong>{{ $othersWon }}</strong> Confirmed Wins</div>
                    <div><strong>{{ $othersLead }}</strong> Leads in Progress</div>
                </div>
            </div>
            <div class="alliance-progress">
                <div class="alliance-progress-fill" style="width:{{ $othersSharePct }}%; background:var(--text-muted);"></div>
            </div>
            <div style="display:flex; justify-content:space-between; font-size:11.5px; color:var(--text-light);">
                <span>{{ $othersSharePct }}% of total House</span>
                <span>Major: YSRCP, BJD, BRS, Ind.</span>
            </div>
        </div>
    </div>

    <!-- ================= 5. PARTY-WISE SEAT TALLY DETAIL ================= -->
    <div class="section-head brand-accent" style="margin-top:10px; margin-bottom:20px;">
        <h2>Party-Wise Seat Standings</h2>
    </div>

    <div style="background:var(--card-bg); border:1px solid var(--border-color); border-radius:var(--radius-md); padding:20px; box-shadow:var(--shadow-sm); margin-bottom:36px;">
        <div style="display:flex; flex-direction:column; gap:16px;">
            @forelse($elections as $party)
                @php
                    $pColor = $party->party_color ?: '#10B981';
                    $pTotal = (int)$party->seats_won + (int)$party->seats_leading;
                    $pPct = $totalSeats > 0 ? round(($pTotal / $totalSeats) * 100, 1) : 0;
                @endphp
                <div class="party-standing-row" style="display:grid; grid-template-columns:minmax(180px, 1.4fr) minmax(200px, 2fr) 90px; gap:16px; align-items:center; padding-bottom:14px; border-bottom:1px solid var(--border-color);">
                    <div style="display:flex; align-items:center; gap:12px;">
                        <span style="width:12px; height:38px; border-radius:4px; background:{{ $pColor }}; flex-shrink:0;"></span>
                        <div>
                            <div style="font-size:15px; font-weight:800; color:var(--text-main);">{{ $party->party_name }}</div>
                            <div style="font-size:12px; color:var(--text-muted);">{{ $party->alliance_name ?: 'Independent' }} • {{ $party->election_name }}</div>
                        </div>
                    </div>
                    <div class="party-standing-bar-col">
                        <div style="display:flex; justify-content:space-between; font-size:11.5px; color:var(--text-muted); margin-bottom:5px;">
                            <span>{{ $party->seats_won }} Confirmed Won • {{ $party->seats_leading }} Leading</span>
                            <span>{{ $pPct }}% Share</span>
                        </div>
                        <div style="height:8px; background:var(--page-bg); border-radius:99px; overflow:hidden; border:1px solid var(--border-color);">
                            <div style="width:{{ $pPct }}%; height:100%; background:{{ $pColor }}; border-radius:99px;"></div>
                        </div>
                    </div>
                    <div style="text-align:right;">
                        <div style="font-size:24px; font-weight:900; color:var(--text-main); line-height:1;">{{ $pTotal }}</div>
                        <span style="font-size:10px; font-weight:800; color:var(--text-light); text-transform:uppercase;">Seats</span>
                    </div>
                </div>
            @empty
                <p style="text-align:center; padding:24px; color:var(--text-muted);">Election results data is being synchronized.</p>
            @endforelse
        </div>
    </div>

    <!-- ================= 5. CONTESTS TO WATCH (EDITOR'S PICK) ================= -->
    <div class="section-head brand-accent" style="margin-top:10px; margin-bottom:18px;">
        <div style="display:flex; justify-content:space-between; align-items:flex-end; width:100%;">
            <div>
                <span style="font-size:11px; font-weight:800; color:#dc2626; text-transform:uppercase; letter-spacing:0.5px; display:block; margin-bottom:2px;">
                    Editorial High-Stakes Matrix
                </span>
                <h2 style="margin:0;">Contests to Watch</h2>
            </div>
            <span style="font-size:12px; color:var(--text-muted); font-weight:600;">Key races redrawing India's political map</span>
        </div>
    </div>

    <div class="contests-watch-grid">
        @foreach($contestsToWatch as $cw)
            <div class="contest-watch-card">
                <div>
                    <div class="contest-top-row">
                        <span class="contest-state-chip">{{ $cw['state'] }} • {{ $cw['year'] }}</span>
                        <span class="contest-badge-pill" style="background:{{ $cw['badge_color'] }}18; color:{{ $cw['badge_color'] }}; border:1px solid {{ $cw['badge_color'] }}44;">
                            {{ $cw['badge'] }}
                        </span>
                    </div>
                    <h3 class="contest-title-h3">{{ $cw['title'] }}</h3>
                    <p class="contest-summary-p">{{ $cw['summary'] }}</p>
                </div>

                <div>
                    <div class="contest-parties-bar">
                        @foreach($cw['parties'] as $p)
                            <div style="display:flex; justify-content:space-between; align-items:center; font-size:12.5px;">
                                <span style="font-weight:800; color:{{ $p['color'] }}; display:inline-flex; align-items:center; gap:6px;">
                                    <span style="width:8px; height:8px; border-radius:50%; background:{{ $p['color'] }};"></span>
                                    {{ $p['name'] }}
                                </span>
                                <span style="color:var(--text-muted); font-size:11.5px; font-weight:600;">{{ $p['strength'] }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="contest-footer-info">
                        <span><strong>{{ $cw['seats'] }}</strong> Assembly Seats</span>
                        <span style="font-weight:700;">{{ $cw['incumbent'] }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- ================= 7. STATE-BY-STATE SEAT MATRIX ================= -->
    <div class="section-head brand-accent" style="margin-top:10px; margin-bottom:20px;">
        <h2>State-by-State Seat Matrix</h2>
    </div>

    <div class="state-matrix-card">
        <table class="matrix-table">
            <thead>
                <tr>
                    <th>State / Territory</th>
                    <th style="text-align:center;">Total Seats</th>
                    <th style="color:#f97316;">BJP Seats</th>
                    <th style="color:#0284c7;">INC Seats</th>
                    <th style="color:var(--text-muted);">Others</th>
                    <th>Leading Alliance</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stateMatrix as $row)
                    @php
                        $leadBadgeBg = match($row['leader']) {
                            'BJP' => '#f97316',
                            'INC' => '#0284c7',
                            default => 'var(--text-muted)'
                        };
                    @endphp
                    <tr>
                        <td><strong>{{ $row['state'] }}</strong></td>
                        <td style="text-align:center; font-weight:700;">{{ $row['total'] }}</td>
                        <td><strong style="color:#f97316;">{{ $row['nda'] ?? 0 }}</strong></td>
                        <td><strong style="color:#0284c7;">{{ $row['india'] ?? 0 }}</strong></td>
                        <td><strong style="color:var(--text-muted);">{{ $row['others'] ?? 0 }}</strong></td>
                        <td>
                            <span style="background:{{ $leadBadgeBg }}; color:#fff; font-size:11px; font-weight:800; padding:3px 8px; border-radius:4px;">
                                {{ $row['leader'] }} Lead
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- ================= 8. ELECTION GROUND REPORTS & INVESTIGATIVE COVERAGE ================= -->
    @if(isset($electionNews) && $electionNews->isNotEmpty())
        <section style="margin-top:36px;">
            <div class="section-head brand-accent">
                <h2>Election Ground Reports & Ground Analysis</h2>
            </div>
            <div class="news-grid">
                @foreach($electionNews as $item)
                    <article class="news-card">
                        <a href="{{ route('news.show', $item->slug) }}" class="news-card-img-wrap">
                            <img src="{{ $item->thumbnail ?: $item->featured_image ?: 'https://images.unsplash.com/photo-1540910419892-4a36d2c3266c?w=600&auto=format&fit=crop&q=80' }}" alt="{{ $item->title }}">
                        </a>
                        <div class="news-card-body">
                            <div class="kicker">
                                <span>{{ $item->category?->name ?? 'Election Desk' }}</span>
                                <span class="dot">•</span>
                                <span>{{ $item->publish_date?->format('M d, Y') }}</span>
                            </div>
                            <h3><a href="{{ route('news.show', $item->slug) }}">{{ $item->title }}</a></h3>
                            <p>{{ \Illuminate\Support\Str::limit($item->short_description ?: strip_tags($item->full_content), 105) }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

@endsection

@push('scripts')
<script>
    // Live Auto-Refresh Countdown Timer for Verified ECI Status
    (function() {
        let secondsLeft = 60;
        const countdownEl = document.getElementById('eciCountdown');
        if (!countdownEl) return;

        const timer = setInterval(function() {
            secondsLeft--;
            if (secondsLeft <= 0) {
                clearInterval(timer);
                countdownEl.innerText = "Syncing...";
                window.location.reload();
            } else {
                countdownEl.innerText = secondsLeft + "s";
            }
        }, 1000);
    })();
</script>
@endpush
