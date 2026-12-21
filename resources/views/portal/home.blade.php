@extends('layouts.portal')

@section('title', \App\Helpers\PortalLang::t('home_meta_title'))

@push('head')
<style>
/* ==========================================================================
   ULTRA-MODERN TECH MEDIA THEME - BAAZ KI NAZAR HOMEPAGE
   ========================================================================== */
:root,
body.dark-theme {
    --ds-crimson: #e10600;
    --ds-crimson-glow: rgba(225, 6, 0, 0.28);
    --ds-indigo: #ff4d4d;
    --ds-indigo-glow: rgba(255, 77, 77, 0.25);
    --ds-cyan: #e10600;
    --ds-cyan-glow: rgba(225, 6, 0, 0.25);
    --ds-amber: #f59e0b;
    --ds-emerald: #16a34a;
    --ds-dark-bg: #0D0D0D;
    --ds-dark-card: #161616;
    --ds-dark-card-hover: #2A2A2A;
    --ds-dark-border: #2A2A2A;
    --ds-dark-border-glow: rgba(225, 6, 0, 0.35);
    --ds-surface: #161616;
    --ds-surface-subtle: #0D0D0D;
    --ds-surface-border: #2A2A2A;
    --ds-text-primary: #F8FAFC;
    --ds-text-muted: #A1A1A6;
    --ds-radius-sm: 8px;
    --ds-radius-md: 14px;
    --ds-radius-lg: 20px;
    --ds-radius-xl: 28px;
}

body.light-theme {
    --ds-surface: #FFFFFF;
    --ds-surface-subtle: #F6F6F7;
    --ds-surface-border: #E3E3E6;
    --ds-text-primary: #161616;
    --ds-text-muted: #5F5F66;
}

/* Base Tech Media Utilities */
.tech-container {
    width: 100%;
    max-width: 100%;
    margin: 0 auto;
    padding: 0;
}
@media (min-width: 768px) {
    .tech-container { padding: 0; }
}

/* Cyber Glow & Glassmorphism */
.cyber-card {
    background: var(--ds-surface);
    border: 1px solid var(--ds-surface-border);
    border-radius: var(--ds-radius-md);
    transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
    overflow: hidden;
}
body.dark-theme .cyber-card {
    background: rgba(22, 22, 22, 0.88);
    backdrop-filter: blur(12px);
    border-color: rgba(255, 255, 255, 0.08);
}
.cyber-card:hover {
    border-color: rgba(225, 6, 0, 0.4);
    box-shadow: 0 12px 32px -8px var(--ds-crimson-glow);
    transform: translateY(-3px);
}

.cyber-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    padding: 4px 10px;
    border-radius: 9999px;
    white-space: nowrap;
    background: rgba(225, 6, 0, 0.14);
    color: var(--ds-crimson);
    border: 1px solid rgba(225, 6, 0, 0.25);
}
.cyber-badge-cyan {
    background: rgba(225, 6, 0, 0.12);
    color: var(--ds-cyan);
    border-color: rgba(225, 6, 0, 0.3);
}
.cyber-badge-indigo {
    background: rgba(225, 6, 0, 0.12);
    color: var(--ds-indigo);
    border-color: rgba(225, 6, 0, 0.3);
}
.cyber-badge-amber {
    background: rgba(245, 158, 11, 0.12);
    color: var(--ds-amber);
    border-color: rgba(245, 158, 11, 0.3);
}
.cyber-badge-emerald {
    background: rgba(22, 163, 74, 0.12);
    color: var(--ds-emerald);
    border-color: rgba(22, 163, 74, 0.3);
}

.live-beacon {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--ds-crimson);
    display: inline-block;
    box-shadow: 0 0 10px var(--ds-crimson);
    animation: beaconPulse 1.4s infinite;
}
@keyframes beaconPulse {
    0%, 100% { opacity: 1; transform: scale(1); box-shadow: 0 0 0 0 rgba(225, 6, 0, 0.7); }
    50% { opacity: 0.6; transform: scale(1.15); box-shadow: 0 0 0 7px rgba(225, 6, 0, 0); }
}

/* ================= 1. INTERACTIVE QUICK JUMP BAR ================= */
.quick-jump-sticky {
    position: sticky;
    top: 56px;
    z-index: 45;
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border-bottom: 1px solid var(--ds-surface-border);
    padding: 8px 0;
    margin-bottom: 24px;
    transition: background 0.2s;
}
body.dark-theme .quick-jump-sticky {
    background: rgba(13, 13, 13, 0.92);
    border-color: rgba(255, 255, 255, 0.08);
}
.quick-jump-scroll {
    display: flex;
    align-items: center;
    gap: 8px;
    overflow-x: auto;
    scrollbar-width: none;
    -ms-overflow-style: none;
    padding: 2px 4px;
}
.quick-jump-scroll::-webkit-scrollbar { display: none; }
.jump-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 700;
    padding: 6px 14px;
    border-radius: 9999px;
    background: var(--ds-surface-subtle);
    border: 1px solid var(--ds-surface-border);
    color: var(--ds-text-muted);
    white-space: nowrap;
    text-decoration: none;
    transition: all 0.2s ease;
    cursor: pointer;
}
.jump-pill:hover, .jump-pill.active {
    background: #161616;
    color: #ffffff;
    border-color: #161616;
    box-shadow: 0 4px 14px rgba(22, 22, 22, 0.25);
}
body.dark-theme .jump-pill:hover, body.dark-theme .jump-pill.active {
    background: var(--ds-crimson);
    border-color: var(--ds-crimson);
    color: #ffffff;
    box-shadow: 0 4px 16px var(--ds-crimson-glow);
}

/* ================= 2. HERO SHOWCASE DECK (UNIFIED CARD DESIGN) ================= */
.hero-showcase-container {
    background: #FFFFFF;
    border: 1px solid var(--border-color);
    border-radius: 20px;
    padding: 24px 20px;
    box-shadow: 0 4px 24px -2px rgba(0, 0, 0, 0.05);
    display: grid;
    grid-template-columns: 1fr;
    gap: 24px;
    align-items: stretch;
    margin-bottom: 24px;
}
body.dark-theme .hero-showcase-container {
    background: #161616;
    border-color: rgba(255, 255, 255, 0.08);
    box-shadow: 0 4px 24px -2px rgba(0, 0, 0, 0.35);
}
@media (min-width: 1024px) {
    .hero-showcase-container {
        grid-template-columns: 225px minmax(0, 1.42fr) minmax(320px, 1.15fr);
        gap: 26px;
        min-height: 485px;
        padding: 32px 30px;
    }
}
@media (min-width: 1280px) {
    .hero-showcase-container {
        grid-template-columns: 240px minmax(0, 1.45fr) minmax(340px, 1.16fr);
        gap: 28px;
        min-height: 500px;
        padding: 34px 32px;
    }
}

/* 1. Left Column: Brand & Action */
.hero-showcase-left {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: 100%;
}
.hero-left-top {
    display: flex;
    flex-direction: column;
}
.hero-breaking-brand-heading,
html[lang="hi"] .hero-breaking-brand-heading,
html[lang="hi"] h1.hero-breaking-brand-heading {
    font-family: 'Playfair Display', Georgia, 'Times New Roman', serif !important;
    font-size: clamp(30px, 2.5vw, 38px);
    font-weight: 800 !important;
    line-height: 1.15 !important;
    color: var(--text-main);
    letter-spacing: -0.5px !important;
    margin: 0 0 16px 0;
}
body.dark-theme .hero-breaking-brand-heading,
html[lang="hi"] body.dark-theme .hero-breaking-brand-heading {
    color: var(--text-main);
}
.hero-breaking-pulse-divider {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0 0 18px 0;
    width: 100%;
}
.hero-pulse-svg {
    flex-shrink: 0;
}
.hero-pulse-line {
    flex: 1;
    height: 1.2px;
    background: linear-gradient(90deg, #ff4d4d 0%, #FECACA 50%, rgba(254, 202, 202, 0.2) 100%);
}
body.dark-theme .hero-pulse-line {
    background: linear-gradient(90deg, #e10600 0%, rgba(225, 6, 0, 0.4) 60%, transparent 100%);
}
.hero-brand-tagline {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    font-size: 13.5px;
    line-height: 1.5;
    color: var(--text-muted);
    margin: 0;
    font-weight: 450;
}
body.dark-theme .hero-brand-tagline {
    color: var(--text-muted);
}
.hero-left-action {
    margin-top: auto;
    padding-top: 24px;
}
.hero-read-story-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #e10600;
    color: #FFFFFF !important;
    font-size: 13.5px;
    font-weight: 700;
    padding: 10.5px 22px;
    border-radius: 8px;
    text-decoration: none;
    box-shadow: 0 4px 14px rgba(225, 6, 0, 0.32);
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}
.hero-read-story-btn:hover {
    background: #b80500;
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(225, 6, 0, 0.45);
}

/* Responsive separation for Left Column Breaking News: Desktop vs Mobile */
.desktop-breaking-view {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: 100%;
}
.mobile-breaking-view {
    display: none !important;
}

/* 2. Center Column: Hero Spotlight */
.hero-showcase-center {
    height: 100%;
    min-height: 440px;
    display: flex;
}
.hero-editorial-card {
    position: relative;
    width: 100%;
    height: 100%;
    min-height: 440px;
    border-radius: 18px;
    overflow: hidden;
    background: #0D0D0D;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
}
.hero-editorial-bg-link {
    position: absolute;
    inset: 0;
    z-index: 1;
}
.hero-editorial-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
}
.hero-editorial-card:hover .hero-editorial-img {
    transform: scale(1.04);
}
.hero-editorial-gradient {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(13, 13, 13, 0.15) 0%, rgba(13, 13, 13, 0.58) 40%, rgba(13, 13, 13, 0.96) 80%);
}
.hero-editorial-content {
    position: relative;
    z-index: 2;
    padding: 24px 22px;
    color: #FFFFFF;
}
.hero-editorial-badge {
    display: inline-block;
    background: #e10600;
    color: #FFFFFF;
    font-size: 10px;
    font-weight: 850;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    padding: 3.5px 8.5px;
    border-radius: 4px;
    margin-bottom: 12px;
}
.hero-editorial-title {
    font-size: clamp(18.5px, 1.7vw, 22px);
    font-weight: 800;
    line-height: 1.34;
    letter-spacing: -0.2px;
    margin: 0 0 10px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.hero-editorial-title a {
    color: #FFFFFF;
    text-decoration: none;
    transition: color 0.2s;
}
.hero-editorial-title a:hover {
    color: #ffb3b0;
}
/* Text sits on a dark image gradient, so it must stay light in both themes */
.hero-editorial-desc {
    color: rgba(255, 255, 255, 0.82);
    font-size: 12.5px;
    line-height: 1.55;
    margin: 0 0 14px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.hero-editorial-meta {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    color: rgba(255, 255, 255, 0.75);
    font-weight: 500;
}
.hero-editorial-meta .meta-separator {
    color: rgba(255, 255, 255, 0.6);
}

/* 3. Right Column: 4 Compact Cards */
.hero-showcase-right {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 10px;
    height: 100%;
}
.hero-compact-card {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #FFFFFF;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 8px 10px;
    transition: all 0.2s ease;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.02);
}
body.dark-theme .hero-compact-card {
    background: rgba(22, 22, 22, 0.6);
    border-color: rgba(255, 255, 255, 0.08);
}
.hero-compact-card:hover {
    border-color: #CBD5E1;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
    transform: translateY(-1px);
}
body.dark-theme .hero-compact-card:hover {
    border-color: var(--border-color);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
}
.hero-compact-thumb {
    flex-shrink: 0;
    width: 76px;
    height: 74px;
    border-radius: 8px;
    overflow: hidden;
    background: var(--page-bg);
    display: block;
}
.hero-compact-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}
.hero-compact-card:hover .hero-compact-thumb img {
    transform: scale(1.05);
}
.hero-compact-info {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.hero-compact-cat {
    font-size: 10px;
    font-weight: 850;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    color: var(--brand-dark);
    margin-bottom: 3px;
    display: block;
}
body.dark-theme .hero-compact-cat {
    color: var(--blue-accent);
}
.hero-compact-title {
    font-size: 12.5px;
    font-weight: 750;
    line-height: 1.35;
    color: var(--text-main);
    margin: 0 0 4px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
body.dark-theme .hero-compact-title {
    color: var(--text-main);
}
.hero-compact-title a {
    color: inherit;
    text-decoration: none;
    transition: color 0.15s;
}
.hero-compact-title a:hover {
    color: var(--brand-dark);
}
body.dark-theme .hero-compact-title a:hover {
    color: var(--blue-accent);
}
.hero-compact-time {
    font-size: 11px;
    color: var(--text-muted);
    font-weight: 500;
}
.card-mini-action-btn {
    background: transparent;
    border: none;
    color: var(--ds-text-muted);
    cursor: pointer;
    min-width: 36px;
    min-height: 36px;
    padding: 8px;
    border-radius: var(--ds-radius-sm);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
    margin-left: auto;
}
@media (max-width: 640px) {
    .card-mini-action-btn {
        min-width: 44px;
        min-height: 44px;
    }
}
.card-mini-action-btn:hover {
    color: var(--ds-crimson);
    background: rgba(225, 6, 0, 0.08);
}
.card-mini-action-btn.active {
    color: var(--ds-crimson);
}

/* ================= 3. LIVE ELECTION & SPORTS DUAL BATTLEGROUND ================= */
.battleground-section {
    margin-top: 36px;
    margin-bottom: 36px;
}
.battleground-grid-split {
    display: grid;
    grid-template-columns: minmax(0, 1.45fr) minmax(320px, 1fr);
    gap: 24px;
    align-items: stretch;
}
.battleground-grid-split-reverse {
    display: grid;
    grid-template-columns: minmax(320px, 1fr) minmax(0, 1.45fr);
    gap: 24px;
    align-items: stretch;
}
@media (max-width: 991px) {
    .battleground-grid-split,
    .battleground-grid-split-reverse {
        grid-template-columns: 1fr;
        gap: 20px;
    }
}
.section-headline-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 2px solid var(--ds-surface-border);
    flex-wrap: wrap;
    gap: 12px;
}
body.dark-theme .section-headline-bar {
    border-color: rgba(255, 255, 255, 0.1);
}
.section-title-wrap {
    display: flex;
    align-items: center;
    gap: 10px;
}
.section-icon-box {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(225, 6, 0, 0.14);
    color: var(--ds-crimson);
}
.section-title-text {
    font-size: 22px;
    font-weight: 850;
    color: var(--ds-text-primary);
    letter-spacing: -0.3px;
    margin: 0;
}
.section-action-link {
    font-size: 12.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--ds-crimson);
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
    transition: transform 0.2s;
}
.section-action-link:hover {
    transform: translateX(3px);
}

/* Election War Room Widget */
.war-room-card {
    background: var(--ds-surface);
    border: 1px solid var(--ds-surface-border);
    border-radius: var(--ds-radius-md);
    padding: 24px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
}
body.dark-theme .war-room-card {
    background: rgba(22, 22, 22, 0.92);
    border-color: rgba(255, 255, 255, 0.08);
}
.house-majority-bar {
    background: var(--ds-surface-subtle);
    border: 1px solid var(--ds-surface-border);
    border-radius: var(--ds-radius-sm);
    padding: 16px;
    margin-bottom: 20px;
}
body.dark-theme .house-majority-bar {
    background: rgba(22, 22, 22, 0.85);
    border-color: rgba(255, 255, 255, 0.07);
}
.majority-track-outer {
    position: relative;
    height: 16px;
    background: rgba(161, 161, 166, 0.2);
    border-radius: 8px;
    overflow: visible;
    margin: 10px 0;
    display: flex;
}
.majority-needle {
    position: absolute;
    left: 50%;
    top: -6px;
    bottom: -6px;
    width: 3px;
    background: #161616;
    z-index: 10;
    box-shadow: 0 0 8px rgba(0,0,0,0.4);
}
body.dark-theme .majority-needle {
    background: #ffffff;
    box-shadow: 0 0 10px rgba(255,255,255,0.7);
}
.majority-needle-label {
    position: absolute;
    top: -24px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 10px;
    font-weight: 800;
    background: #161616;
    color: #ffffff;
    padding: 2px 7px;
    border-radius: 4px;
    white-space: nowrap;
}
body.dark-theme .majority-needle-label {
    background: #ffffff;
    color: #161616;
}
.party-grid-two {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 16px;
}
.party-stat-box {
    background: var(--ds-surface-subtle);
    border: 1px solid var(--ds-surface-border);
    border-radius: var(--ds-radius-sm);
    padding: 16px;
    position: relative;
    overflow: hidden;
    transition: all 0.2s;
}
body.dark-theme .party-stat-box {
    background: rgba(22, 22, 22, 0.6);
    border-color: rgba(255, 255, 255, 0.06);
}
.party-stat-box:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.06);
}
.party-stat-bar-accent {
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
}

/* Sports Stadium Match Card */
.sports-stadium-card {
    background: var(--ds-surface);
    border: 1px solid var(--ds-surface-border);
    border-radius: var(--ds-radius-md);
    padding: 24px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
}
body.dark-theme .sports-stadium-card {
    background: rgba(22, 22, 22, 0.92);
    border-color: rgba(255, 255, 255, 0.08);
}
.match-arena-box {
    background: var(--ds-surface-subtle);
    border: 1px solid var(--ds-surface-border);
    border-radius: var(--ds-radius-sm);
    padding: 16px;
    margin-bottom: 14px;
    transition: all 0.2s;
}
body.dark-theme .match-arena-box {
    background: rgba(22, 22, 22, 0.6);
    border-color: rgba(255, 255, 255, 0.06);
}
.match-arena-box:hover {
    border-color: var(--ds-amber);
    box-shadow: 0 6px 16px rgba(245, 158, 11, 0.12);
}
.scoreboard-teams-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    background: var(--ds-surface);
    border: 1px solid var(--ds-surface-border);
    border-radius: 8px;
    padding: 12px 16px;
    margin: 10px 0;
}
body.dark-theme .scoreboard-teams-row {
    background: rgba(22, 22, 22, 0.82);
    border-color: rgba(255, 255, 255, 0.08);
}

/* ================= 4. VIRAL HEATMAP & TRENDING MATRIX ================= */
.trending-hub-section {
    margin-top: 36px;
    margin-bottom: 36px;
}
.trending-matrix-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 24px;
}
@media (min-width: 1024px) {
    .trending-matrix-grid {
        grid-template-columns: minmax(320px, 1fr) minmax(0, 1.45fr);
    }
}
.trending-rank-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 14px 16px;
    border-radius: var(--ds-radius-sm);
    background: var(--ds-surface);
    border: 1px solid var(--ds-surface-border);
    transition: all 0.25s;
    margin-bottom: 12px;
}
body.dark-theme .trending-rank-item {
    background: rgba(22, 22, 22, 0.72);
    border-color: rgba(255, 255, 255, 0.06);
}
.trending-rank-item:hover {
    transform: translateX(6px);
    border-color: var(--ds-crimson);
    box-shadow: 0 8px 24px var(--ds-crimson-glow);
}
.rank-num-stencil {
    font-family: ui-monospace, SFMono-Regular, monospace;
    font-size: 26px;
    font-weight: 900;
    color: var(--ds-crimson);
    min-width: 48px;
    line-height: 1;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.trending-rank-item:nth-child(n+3) .rank-num-stencil {
    color: var(--ds-text-muted);
}

/* ================= 5. BENTO & CATEGORY DESKS ================= */
.desks-section {
    margin-top: 48px;
}
.desk-category-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid var(--ds-surface-border);
}
body.dark-theme .desk-category-header {
    border-color: rgba(255, 255, 255, 0.08);
}
.bento-desk-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
    margin-bottom: 40px;
}
@media (min-width: 640px) {
    .bento-desk-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media (min-width: 1024px) {
    .bento-desk-grid {
        grid-template-columns: repeat(4, 1fr);
    }
}
.bento-desk-card {
    background: var(--ds-surface);
    border: 1px solid var(--ds-surface-border);
    border-radius: var(--ds-radius-md);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1);
}
body.dark-theme .bento-desk-card {
    background: rgba(22, 22, 22, 0.88);
    border-color: rgba(255, 255, 255, 0.08);
}
.bento-desk-card:hover {
    transform: translateY(-4px);
    border-color: var(--ds-crimson);
    box-shadow: 0 14px 28px -10px var(--ds-crimson-glow);
}
.bento-img-wrap {
    position: relative;
    aspect-ratio: 16/9;
    background: #161616;
    overflow: hidden;
}
.bento-img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}
.bento-desk-card:hover .bento-img-wrap img {
    transform: scale(1.06);
}
.bento-body {
    padding: 16px;
    display: flex;
    flex-direction: column;
    flex: 1;
}
.bento-headline {
    font-size: 15px;
    font-weight: 750;
    line-height: 1.35;
    color: var(--ds-text-primary);
    margin: 8px 0 6px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.bento-headline a {
    color: inherit;
    text-decoration: none;
}
.bento-headline a:hover {
    color: var(--ds-crimson);
}
.bento-excerpt {
    font-size: 13px;
    color: var(--ds-text-muted);
    line-height: 1.5;
    margin-bottom: 12px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.bento-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: auto;
    padding-top: 10px;
    border-top: 1px solid var(--ds-surface-border);
    font-size: 11.5px;
    color: var(--ds-text-muted);
}
body.dark-theme .bento-footer {
    border-color: rgba(255, 255, 255, 0.06);
}

/* ================= 6. FUTURISTIC NEWSLETTER WIRE ================= */
.newsletter-terminal {
    margin: 50px 0 20px;
    border-radius: var(--ds-radius-lg);
    background: linear-gradient(135deg, #0D0D0D 0%, #161616 50%, #161616 100%);
    border: 1px solid rgba(255, 255, 255, 0.12);
    padding: clamp(28px, 4vw, 48px);
    color: #ffffff;
    box-shadow: 0 20px 50px rgba(0,0,0,0.3);
    position: relative;
    overflow: hidden;
}
.newsletter-terminal::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -20%;
    width: 80%;
    height: 160%;
    background: radial-gradient(circle, rgba(225, 6, 0, 0.25) 0%, transparent 60%);
    pointer-events: none;
}
.newsletter-input-group {
    display: flex;
    align-items: center;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.18);
    border-radius: var(--ds-radius-sm);
    padding: 6px;
    max-width: 460px;
    transition: all 0.2s;
}
.newsletter-input-group:focus-within {
    border-color: var(--ds-crimson);
    box-shadow: 0 0 0 3px var(--ds-crimson-glow);
}
.newsletter-input-group input {
    background: transparent;
    border: none;
    outline: none;
    color: #ffffff;
    font-size: 14px;
    padding: 8px 12px;
    flex: 1;
}
.newsletter-input-group input::placeholder {
    color: #A1A1A6;
}

/* ================= COMPREHENSIVE MOBILE VIEW OPTIMIZATIONS ================= */
@media (max-width: 1024px) {
    .quick-jump-sticky {
        top: 0;
    }
    .hero-showcase-container {
        grid-template-columns: 1fr;
        gap: 20px;
        padding: 20px;
    }
    .hero-showcase-center {
        min-height: 360px;
    }
    .hero-editorial-card {
        min-height: 360px;
    }
}

@media (max-width: 768px) {
    .quick-jump-sticky {
        top: 0;
        padding: 6px 0;
        margin-bottom: 16px;
    }
    .jump-pill {
        font-size: 11.5px;
        padding: 5px 12px;
    }
    .hero-showcase-container {
        padding: 14px 12px;
        border-radius: 16px;
        gap: 16px;
        margin-bottom: 20px;
    }
    .desktop-breaking-view {
        display: none !important;
    }
    .mobile-breaking-view {
        display: flex !important;
        flex-direction: column;
        width: 100%;
    }
    .mobile-breaking-card {
        background: #FFFFFF;
        border: 1px solid rgba(225, 6, 0, 0.2);
        border-radius: 14px;
        padding: 14px 14px 16px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
        position: relative;
        overflow: hidden;
    }
    body.dark-theme .mobile-breaking-card {
        background: #161616;
        border-color: rgba(225, 6, 0, 0.35);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
    }
    .mobile-breaking-badge-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
        gap: 8px;
    }
    .mobile-breaking-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #FEE2E2;
        color: #e10600;
        font-size: 11px;
        font-weight: 850;
        letter-spacing: 0.6px;
        padding: 4px 9px;
        border-radius: 6px;
        text-transform: uppercase;
    }
    body.dark-theme .mobile-breaking-pill {
        background: rgba(225, 6, 0, 0.22);
        color: #ff4d4d;
    }
    .mobile-live-beacon {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #e10600;
        box-shadow: 0 0 0 0 rgba(225, 6, 0, 0.7);
        animation: mobileBeaconPulse 1.6s infinite;
    }
    @keyframes mobileBeaconPulse {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(225, 6, 0, 0.7); }
        70% { transform: scale(1.1); box-shadow: 0 0 0 6px rgba(225, 6, 0, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(225, 6, 0, 0); }
    }
    .mobile-breaking-time {
        font-size: 11px;
        font-weight: 600;
        color: var(--text-muted);
    }
    body.dark-theme .mobile-breaking-time {
        color: var(--text-muted);
    }
    .mobile-breaking-lead-title {
        font-size: 16.5px !important;
        font-weight: 800 !important;
        line-height: 1.35 !important;
        color: var(--text-main);
        margin: 0 0 8px 0;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
        text-decoration: none;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    body.dark-theme .mobile-breaking-lead-title {
        color: var(--text-main);
    }
    .mobile-breaking-lead-link {
        text-decoration: none;
        display: block;
    }
    .mobile-breaking-lead-link:hover .mobile-breaking-lead-title {
        color: #e10600;
    }
    .mobile-breaking-lead-desc {
        font-size: 12px;
        line-height: 1.45;
        color: var(--text-muted);
        margin: 0 0 12px 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    body.dark-theme .mobile-breaking-lead-desc {
        color: var(--text-muted);
    }
    .mobile-breaking-feed-box {
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px dashed rgba(225, 6, 0, 0.2);
        display: flex;
        flex-direction: column;
        gap: 7px;
    }
    body.dark-theme .mobile-breaking-feed-box {
        border-top-color: rgba(225, 6, 0, 0.25);
    }
    .mobile-feed-header {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.6px;
        color: #e10600;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    body.dark-theme .mobile-feed-header {
        color: #ff4d4d;
    }
    .mobile-feed-header-dot {
        width: 4px;
        height: 4px;
        background: #e10600;
        border-radius: 50%;
    }
    .mobile-feed-list {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .mobile-feed-link {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        font-size: 12px;
        line-height: 1.35;
        color: var(--text-main);
        text-decoration: none;
        font-weight: 550;
        transition: color 0.15s;
    }
    body.dark-theme .mobile-feed-link {
        color: #CBD5E1;
    }
    .mobile-feed-link:hover {
        color: #e10600;
    }
    body.dark-theme .mobile-feed-link:hover {
        color: #ff4d4d;
    }
    .mobile-feed-bullet {
        color: #e10600;
        font-size: 10px;
        line-height: 1.5;
        flex-shrink: 0;
    }
    .mobile-read-btn {
        width: 100%;
        margin-top: 12px;
        justify-content: center;
        padding: 10px 16px;
        font-size: 13px;
        min-height: 44px;
    }
    .hero-breaking-brand-heading,
    html[lang="hi"] .hero-breaking-brand-heading,
    html[lang="hi"] h1.hero-breaking-brand-heading {
        font-size: 26px !important;
        line-height: 1.15 !important;
        margin: 0 0 12px;
    }
    .hero-breaking-pulse-divider {
        margin: 0 0 14px;
    }
    .hero-read-story-btn {
        width: 100%;
        justify-content: center;
        padding: 10px 16px;
        font-size: 13px;
        min-height: 44px;
    }
    .hero-showcase-center {
        min-height: 300px;
    }
    .hero-editorial-card {
        min-height: 300px;
        border-radius: 14px;
    }
    .hero-editorial-content {
        padding: 16px 14px;
    }
    .hero-editorial-title {
        font-size: 19px;
        line-height: 1.3;
    }
    .hero-editorial-desc {
        font-size: 12.5px;
        -webkit-line-clamp: 2;
        margin-bottom: 10px;
    }
    .hero-showcase-right {
        gap: 10px;
    }
    .hero-compact-card {
        padding: 8px 10px;
        gap: 10px;
        border-radius: 10px;
    }
    .hero-compact-thumb {
        width: 84px;
        height: 64px;
        border-radius: 8px;
    }
    .hero-compact-title {
        font-size: 12.5px;
        line-height: 1.35;
    }
    .battleground-section,
    .trending-hub-section,
    .desks-section {
        margin-top: 24px;
        margin-bottom: 24px;
    }
    .sports-stadium-card {
        padding: 16px 14px;
        border-radius: 14px;
    }
    .scoreboard-teams-row {
        padding: 10px 12px;
        gap: 10px;
    }
    .party-grid-two {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    .party-stat-box {
        padding: 12px;
    }
    .trending-rank-item {
        padding: 10px 12px;
        gap: 12px;
        border-radius: 10px;
    }
    .rank-num-stencil {
        font-size: 20px;
        min-width: 36px;
    }
    .bento-desk-grid {
        gap: 14px;
        margin-bottom: 24px;
    }
    .bento-desk-card {
        border-radius: 12px;
    }
    .bento-content {
        padding: 14px 12px;
    }
    .newsletter-terminal {
        margin: 30px 0 16px;
        padding: 24px 16px;
        border-radius: 16px;
    }
    .newsletter-input-group {
        flex-direction: column;
        background: transparent;
        border: none;
        padding: 0;
        gap: 10px;
    }
    .newsletter-input-group input {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 8px;
        width: 100%;
        padding: 12px 14px;
        min-height: 44px;
    }
    .newsletter-input-group button {
        width: 100%;
        min-height: 44px;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .party-grid-two {
        grid-template-columns: 1fr;
    }
    .hero-brand-headline {
        font-size: 21px;
    }
    .hero-showcase-center {
        min-height: 260px;
    }
    .hero-editorial-card {
        min-height: 260px;
    }
    .hero-editorial-title {
        font-size: 17px;
    }
    .bento-desk-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush

@section('content')

    <!-- ================= 1. HERO COMMAND DECK (BREAKING SPOTLIGHT & VELOCITY STREAM) ================= -->
    @php
        $mainHero = $heroNews ?? $latestNews->first();
    @endphp
    <section id="heroDeck" class="tech-container" style="margin-bottom: 24px;">
        <div class="hero-showcase-container">

            <!-- 1. Left Column: Brand & Timely Updates Deck -->
            <div class="hero-showcase-left">
                <!-- Desktop View (preserved as is) -->
                <div class="desktop-breaking-view">
                    <div class="hero-left-top">
                        <h1 class="hero-breaking-brand-heading">
                            {{ \App\Helpers\PortalLang::t('section_breaking') }}
                        </h1>

                        <div class="hero-breaking-pulse-divider">
                            <svg class="hero-pulse-svg" width="34" height="14" viewBox="0 0 44 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <!-- <path d="M1 8H10L13.5 2L17.5 14L21.5 5L24.5 10L26.5 8H43" stroke="#DC2626" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/> -->
                            </svg>
                            <span class="hero-pulse-line"></span>
                        </div>

                        <p class="hero-brand-tagline">
                            {{ \App\Helpers\PortalLang::t('section_breaking_desc') }}
                        </p>
                    </div>

                    <div class="hero-left-action">
                        <a href="{{ $mainHero ? route('news.show', $mainHero->slug) : '#latest' }}" class="hero-read-story-btn">
                            <span>{{ \App\Helpers\PortalLang::t('read_more') }}</span>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Mobile View Only: Dynamic Breaking News Titles Deck -->
                @php
                    $mobileTopBreaking = ($breakingNews && $breakingNews->isNotEmpty()) ? $breakingNews->first() : $mainHero;
                    $mobileSecondaryBreaking = ($breakingNews && $breakingNews->count() > 1) ? $breakingNews->slice(1, 3) : collect();
                @endphp
                <div class="mobile-breaking-view">
                    <div class="mobile-breaking-card">
                        <div class="mobile-breaking-badge-row">
                            <span class="mobile-breaking-pill">
                                <span class="mobile-live-beacon"></span>
                                {{ \App\Helpers\PortalLang::t('breaking_news') ?? 'BREAKING NEWS' }}
                            </span>
                            @if($mobileTopBreaking && $mobileTopBreaking->publish_date)
                                <span class="mobile-breaking-time">
                                    {{ \Carbon\Carbon::parse($mobileTopBreaking->publish_date)->diffForHumans() }}
                                </span>
                            @else
                                <span class="mobile-breaking-time">{{ \App\Helpers\PortalLang::t('live_updates') }}</span>
                            @endif
                        </div>

                        @if($mobileTopBreaking)
                            <a href="{{ route('news.show', $mobileTopBreaking->slug) }}" class="mobile-breaking-lead-link">
                                <h2 class="mobile-breaking-lead-title">{{ $mobileTopBreaking->title }}</h2>
                            </a>
                            @if(!empty($mobileTopBreaking->short_description))
                                <p class="mobile-breaking-lead-desc">{{ Str::limit($mobileTopBreaking->short_description, 95) }}</p>
                            @endif
                        @else
                            <h2 class="mobile-breaking-lead-title">{{ \App\Helpers\PortalLang::t('mobile_breaking_fallback_title') }}</h2>
                            <p class="mobile-breaking-lead-desc">{{ \App\Helpers\PortalLang::t('mobile_breaking_fallback_desc') }}</p>
                        @endif

                        @if($mobileSecondaryBreaking->isNotEmpty())
                            <div class="mobile-breaking-feed-box">
                                <div class="mobile-feed-header">
                                    <span class="mobile-feed-header-dot"></span>
                                    <span>{{ \App\Helpers\PortalLang::t('more_breaking_headlines') }}</span>
                                </div>
                                <div class="mobile-feed-list">
                                    @foreach($mobileSecondaryBreaking as $item)
                                        <a href="{{ route('news.show', $item->slug) }}" class="mobile-feed-link">
                                            <span class="mobile-feed-bullet">▸</span>
                                            <span class="mobile-feed-text">{{ $item->title }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <a href="{{ $mobileTopBreaking ? route('news.show', $mobileTopBreaking->slug) : '#latest' }}" class="hero-read-story-btn mobile-read-btn">
                            <span>{{ \App\Helpers\PortalLang::t('read_more') }}</span>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 2. Center Column: Spotlight Editorial Cinema Card -->
            <div class="hero-showcase-center">
                @if($mainHero)
                    <article class="hero-editorial-card">
                        <a href="{{ route('news.show', $mainHero->slug) }}" class="hero-editorial-bg-link" aria-label="{{ $mainHero->title }}">
                            @if($mainHero->featured_image || $mainHero->thumbnail)
                                <img class="hero-editorial-img" src="{{ $mainHero->featured_image ?: $mainHero->thumbnail }}" alt="{{ $mainHero->title }}" loading="eager">
                            @endif
                            <div class="hero-editorial-gradient"></div>
                        </a>

                        <div class="hero-editorial-content">
                            <span class="hero-editorial-badge">
                                {{ \App\Helpers\PortalLang::t('section_editorial_headline') }}
                            </span>

                            <h2 class="hero-editorial-title">
                                <a href="{{ route('news.show', $mainHero->slug) }}">
                                    {{ $mainHero->title }}
                                </a>
                            </h2>

                            @if($mainHero->short_description)
                                <p class="hero-editorial-desc">
                                    {{ $mainHero->short_description }}
                                </p>
                            @endif

                            <div class="hero-editorial-meta">
                                <span>{{ $mainHero->publish_date?->format('F d, Y') ?? \App\Helpers\PortalLang::t('today') }}</span>
                                <span class="meta-separator">•</span>
                                <span>{{ ceil(str_word_count(strip_tags($mainHero->full_content ?? '')) / 180) }} {{ \App\Helpers\PortalLang::t('min_read') }}</span>
                            </div>
                        </div>
                    </article>
                @else
                    <div class="cyber-card" style="padding: 40px; text-align: center; color: var(--ds-text-muted); width: 100%;">
                        {{ \App\Helpers\PortalLang::t('no_articles_found') }}
                    </div>
                @endif
            </div>

            <!-- 3. Right Column: 4 Stacked Compact News Cards -->
            <div class="hero-showcase-right">
                @php
                    $sideCards = collect([]);
                    if (isset($sideHeadlines) && $sideHeadlines->isNotEmpty()) {
                        $sideCards = $sideCards->merge($sideHeadlines);
                    }
                    if ($sideCards->count() < 4 && isset($latestNews) && $latestNews->isNotEmpty()) {
                        $needed = 4 - $sideCards->count();
                        $fallback = $latestNews->whereNotIn('id', array_merge([$mainHero?->id], $sideCards->pluck('id')->toArray()))->take($needed);
                        $sideCards = $sideCards->merge($fallback);
                    }
                    if ($sideCards->count() < 4 && isset($breakingNews) && $breakingNews->isNotEmpty()) {
                        $needed = 4 - $sideCards->count();
                        $fallback = $breakingNews->whereNotIn('id', array_merge([$mainHero?->id], $sideCards->pluck('id')->toArray()))->take($needed);
                        $sideCards = $sideCards->merge($fallback);
                    }
                    $sideCards = $sideCards->take(4);
                @endphp

                @forelse($sideCards as $item)
                    <article class="hero-compact-card">
                        <a href="{{ route('news.show', $item->slug) }}" class="hero-compact-thumb" aria-label="{{ $item->title }}">
                            <img src="{{ $item->thumbnail ?: $item->featured_image ?: 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=400&auto=format&fit=crop&q=80' }}" alt="{{ $item->title }}" loading="lazy">
                        </a>

                        <div class="hero-compact-info">
                            <span class="hero-compact-cat">
                                {{ $item->category?->display_name ?? \App\Helpers\PortalLang::t('baaz_ki_nazar_news_badge') }}
                            </span>

                            <h3 class="hero-compact-title">
                                <a href="{{ route('news.show', $item->slug) }}">
                                    {{ $item->title }}
                                </a>
                            </h3>

                            <span class="hero-compact-time">
                                {{ $item->publish_date?->diffForHumans() ?? \App\Helpers\PortalLang::t('recent') }}
                            </span>
                        </div>
                    </article>
                @empty
                    <div style="padding: 20px; text-align: center; color: var(--ds-text-muted); font-size: 13px;">
                        {{ \App\Helpers\PortalLang::t('no_articles_found') }}
                    </div>
                @endforelse
            </div>

        </div>
    </section>

    <!-- ================= 2. VIRAL HEATMAP & TRENDING MATRIX ================= -->
    @if(isset($trendingLeadArticle) && $trendingLeadArticle)
        <section id="trendingMatrix" class="tech-container trending-hub-section" aria-label="Viral Heatmap and Trending Stories">
            
            <div class="section-headline-bar">
                <div class="section-title-wrap">
                    <span class="section-icon-box" style="background:rgba(16, 185, 129, 0.14); color:var(--ds-crimson);">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg>
                    </span>
                    <h2 class="section-title-text">{{ \App\Helpers\PortalLang::t('section_trending_now') }}</h2>
                    <span class="cyber-badge">
                        {{ \App\Helpers\PortalLang::t('viral_velocity') }}
                    </span>
                </div>

                <a href="{{ route('search', ['q' => 'trending']) }}" class="section-action-link">
                    <span>{{ \App\Helpers\PortalLang::t('section_view_all_trending') }}</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="trending-matrix-grid">
                
                <!-- Left: Featured Viral Story #01 -->
                <article class="cyber-card" style="display:flex; flex-direction:column; justify-content:space-between; padding:22px;">
                    <div>
                        <a href="{{ route('news.show', $trendingLeadArticle->slug) }}" style="display:block; border-radius:12px; overflow:hidden; aspect-ratio:16/9; background:#111A17; position:relative; margin-bottom:16px;">
                            <img src="{{ $trendingLeadArticle->thumbnail ?: $trendingLeadArticle->featured_image ?: 'https://images.unsplash.com/photo-1585829365295-ab7cd400c167?w=600&auto=format&fit=crop&q=80' }}" alt="{{ $trendingLeadArticle->title }}" style="width:100%; height:100%; object-fit:cover; transition:transform 0.4s ease;" loading="lazy">
                            <span class="cyber-badge" style="position:absolute; top:12px; left:12px; background:var(--brand-color, var(--brand-color)); color:#070D0B; border-color:transparent; font-size:11px; padding:4px 10px;">
                                {{ \App\Helpers\PortalLang::t('viral_rank_one') }}
                            </span>
                        </a>

                        <div style="display:flex; align-items:center; gap:8px; font-size:11.5px; color:var(--ds-crimson); font-weight:700; margin-bottom:6px;">
                            <span>{{ $trendingLeadArticle->category?->display_name ?? 'Trending' }}</span>
                            <span style="color:var(--ds-text-muted);">• {{ $trendingLeadArticle->publish_date?->diffForHumans() ?? \App\Helpers\PortalLang::t('today') }}</span>
                            <span style="color:var(--ds-text-muted);">•</span>
                            <span style="display:inline-flex; align-items:center; gap:3px;">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                {{ number_format($trendingLeadArticle->view_count) }} {{ \App\Helpers\PortalLang::t('views') }}
                            </span>
                        </div>

                        <h3 style="font-size:20px; font-weight:850; line-height:1.28; margin-bottom:10px; color:var(--ds-text-primary);">
                            <a href="{{ route('news.show', $trendingLeadArticle->slug) }}" style="color:inherit; text-decoration:none;">
                                {{ $trendingLeadArticle->title }}
                            </a>
                        </h3>

                        <p style="font-size:14px; color:var(--ds-text-muted); line-height:1.55; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden;">
                            {{ $trendingLeadArticle->short_description }}
                        </p>
                    </div>

                    <div style="display:flex; align-items:center; justify-content:space-between; margin-top:20px; padding-top:14px; border-top:1px solid var(--ds-surface-border);">
                        <a href="{{ route('news.show', $trendingLeadArticle->slug) }}" class="btn-primary-tech" style="padding:9px 18px;">
                            <span>{{ \App\Helpers\PortalLang::t('read_more') }}</span>
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>

                        <div style="display:flex; align-items:center; gap:8px;">
                            <button type="button" class="btn-glass-tech" onclick="copyStoryLink('{{ route('news.show', $trendingLeadArticle->slug) }}', '{{ e($trendingLeadArticle->title) }}')" style="color:var(--ds-text-primary); border-color:var(--ds-surface-border);">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line></svg>
                                <span>{{ \App\Helpers\PortalLang::t('share') }}</span>
                            </button>
                        </div>
                    </div>
                </article>

                <!-- Right: Cyber-Ranked Stories (#02 to #05) -->
                <div>
                    @foreach($trendingList->take(4) as $index => $item)
                        <article class="trending-rank-item">
                            <span class="rank-num-stencil">
                                #{{ sprintf('%02d', $index + 2) }}
                            </span>

                            <div style="flex:1; min-width:0;">
                                <div style="display:flex; align-items:center; gap:8px; margin-bottom:4px;">
                                    <span class="cyber-badge" style="font-size:9.5px; padding:2px 7px;">
                                        {{ $item->category?->display_name ?? 'Viral' }}
                                    </span>
                                    <span style="font-size:11px; color:var(--ds-crimson); font-weight:700;">
                                        🔥 {{ number_format($item->view_count) }} {{ \App\Helpers\PortalLang::t('views') }}
                                    </span>
                                </div>

                                <h4 style="font-size:14.5px; font-weight:750; line-height:1.35; margin-bottom:4px; color:var(--ds-text-primary);">
                                    <a href="{{ route('news.show', $item->slug) }}" style="color:inherit; text-decoration:none;">
                                        {{ $item->title }}
                                    </a>
                                </h4>

                                <div style="font-size:11px; color:var(--ds-text-muted); display:flex; align-items:center; gap:8px;">
                                    <span>{{ $item->publish_date?->diffForHumans() ?? \App\Helpers\PortalLang::t('recent') }}</span>
                                    <span>•</span>
                                    <span>{{ ceil(str_word_count(strip_tags($item->full_content)) / 180) }} {{ \App\Helpers\PortalLang::t('min_read') }}</span>
                                </div>
                            </div>
                        </article>
                    @endforeach

                    <div style="text-align:right; margin-top:14px;">
                        <a href="{{ route('search', ['q' => 'trending']) }}" style="font-size:12px; font-weight:800; color:var(--ds-crimson); text-decoration:none;">
                            {{ \App\Helpers\PortalLang::t('section_view_all_trending') }}
                        </a>
                    </div>
                </div>

            </div>
        </section>
    @endif

    <!-- ================= 3. CURATED TOP HEADLINES WIRE ================= -->
    @if(isset($headlinesLeadArticle) && $headlinesLeadArticle)
        <section id="headlinesWire" class="tech-container battleground-section" aria-label="Curated Top Headlines Wire">
            
            <div class="section-headline-bar">
                <div class="section-title-wrap">
                    <span class="section-icon-box" style="background:rgba(16, 185, 129, 0.12); color:var(--ds-indigo);">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    </span>
                    <h2 class="section-title-text">{{ \App\Helpers\PortalLang::t('section_top_headlines') }}</h2>
                    <span class="cyber-badge cyber-badge-indigo">
                        {{ \App\Helpers\PortalLang::t('editorial_wire') }}
                    </span>
                </div>

                <a href="#editorialDesks" class="section-action-link" style="color:var(--ds-indigo);">
                    <span>{{ \App\Helpers\PortalLang::t('section_view_all_headlines') }}</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="battleground-grid-split">
                
                <!-- Left: Numbered Wire Headlines Stream -->
                <div class="cyber-card" style="padding:22px; display:flex; flex-direction:column; justify-content:space-between;">
                    <div style="display:flex; flex-direction:column; gap:12px;">
                        @foreach($headlinesList->take(4) as $index => $item)
                            <article style="display:flex; gap:14px; align-items:center; padding:10px 0; border-bottom:1px solid var(--ds-surface-border);">
                                <span style="font-family:ui-monospace, monospace; font-size:22px; font-weight:900; color:var(--ds-indigo); min-width:34px; line-height:1;">
                                    {{ sprintf('%02d', $index + 1) }}
                                </span>
                                
                                <div style="flex:1; min-width:0;">
                                    <div style="display:flex; align-items:center; gap:8px; margin-bottom:2px;">
                                        <span class="cyber-badge cyber-badge-indigo" style="font-size:9px; padding:2px 6px;">
                                            {{ $item->category?->display_name ?? 'Headlines' }}
                                        </span>
                                        <span style="font-size:10.5px; color:var(--ds-text-muted);">
                                            {{ $item->publish_date?->diffForHumans() ?? \App\Helpers\PortalLang::t('recent') }}
                                        </span>
                                    </div>
                                    <h4 style="font-size:14px; font-weight:750; line-height:1.35; margin-bottom:2px; color:var(--ds-text-primary);">
                                        <a href="{{ route('news.show', $item->slug) }}" style="color:inherit; text-decoration:none;">
                                            {{ $item->title }}
                                        </a>
                                    </h4>
                                    <div style="font-size:11px; color:var(--ds-text-muted);">
                                        {{ ceil(str_word_count(strip_tags($item->full_content)) / 180) }} {{ \App\Helpers\PortalLang::t('min_read') }} &bull; {{ number_format($item->view_count) }} {{ \App\Helpers\PortalLang::t('views') }}
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:14px; padding-top:10px; border-top:1px dashed var(--ds-surface-border); font-size:11.5px; color:var(--ds-text-muted);">
                        <span>{{ \App\Helpers\PortalLang::t('stay_informed') }} &bull; {{ \App\Helpers\PortalLang::t('ground_dispatches') }}</span>
                        <a href="#editorialDesks" style="color:var(--ds-indigo); font-weight:700;">{{ \App\Helpers\PortalLang::t('section_view_all_headlines') }}</a>
                    </div>
                </div>

                <!-- Right: Featured Headlines Story Card -->
                <article class="cyber-card" style="display:flex; flex-direction:column; justify-content:space-between; padding:20px;">
                    <div>
                        <a href="{{ route('news.show', $headlinesLeadArticle->slug) }}" style="display:block; border-radius:10px; overflow:hidden; aspect-ratio:16/9; background:#111A17; position:relative; margin-bottom:14px;">
                            <img src="{{ $headlinesLeadArticle->thumbnail ?: $headlinesLeadArticle->featured_image ?: 'https://images.unsplash.com/photo-1495020689067-958852a7765e?w=600&auto=format&fit=crop&q=80' }}" alt="{{ $headlinesLeadArticle->title }}" style="width:100%; height:100%; object-fit:cover; transition:transform 0.4s ease;" loading="lazy">
                            <span class="cyber-badge cyber-badge-indigo" style="position:absolute; top:12px; left:12px;">
                                {{ $headlinesLeadArticle->category?->display_name ?? \App\Helpers\PortalLang::t('must_read') }}
                            </span>
                        </a>

                        <div style="display:flex; align-items:center; gap:8px; font-size:11px; color:var(--ds-text-muted); margin-bottom:6px;">
                            <span>{{ $headlinesLeadArticle->publish_date?->format('M d, Y') ?? \App\Helpers\PortalLang::t('today') }}</span>
                            <span>•</span>
                            <span>{{ ceil(str_word_count(strip_tags($headlinesLeadArticle->full_content)) / 180) }} {{ \App\Helpers\PortalLang::t('min_read') }}</span>
                        </div>

                        <h3 style="font-size:17.5px; font-weight:800; line-height:1.3; margin-bottom:8px; color:var(--ds-text-primary);">
                            <a href="{{ route('news.show', $headlinesLeadArticle->slug) }}" style="color:inherit; text-decoration:none;">
                                {{ $headlinesLeadArticle->title }}
                            </a>
                        </h3>

                        <p style="font-size:13.5px; color:var(--ds-text-muted); line-height:1.5; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden;">
                            {{ $headlinesLeadArticle->short_description }}
                        </p>
                    </div>

                    <div style="display:flex; align-items:center; margin-top:16px; padding-top:12px; border-top:1px solid var(--ds-surface-border);">
                        <a href="{{ route('news.show', $headlinesLeadArticle->slug) }}" class="btn-primary-tech" style="background:var(--ds-indigo); box-shadow:0 4px 14px var(--ds-indigo-glow); padding:8px 16px; font-size:12.5px;">
                            <span>{{ \App\Helpers\PortalLang::t('read_more') }}</span>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </article>

            </div>
        </section>
    @endif

    <!-- ================= 5. CATEGORIZED EDITORIAL DESKS (BENTO GRID) ================= -->
    <div id="editorialDesks" class="tech-container desks-section">
        @foreach($categoryBlocks as $block)
            <section style="margin-bottom: 48px;">
                <div class="desk-category-header">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <span style="width:10px; height:10px; border-radius:50%; background:var(--ds-crimson);"></span>
                        <h2 style="font-size:22px; font-weight:850; color:var(--ds-text-primary); margin:0;">
                            {{ $block['category']->display_name }}
                        </h2>
                        <span class="cyber-badge" style="font-size:10px; padding:2px 8px;">
                            {{ count($block['news']) }} {{ \App\Helpers\PortalLang::t('stories_count') }}
                        </span>
                    </div>

                    <a href="{{ route('category.show', $block['category']->slug) }}" class="section-action-link">
                        <span>{{ \App\Helpers\PortalLang::t('section_explore_desk') }}</span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <div class="bento-desk-grid">
                    @foreach($block['news'] as $item)
                        <article class="bento-desk-card">
                            <a href="{{ route('news.show', $item->slug) }}" class="bento-img-wrap" aria-label="{{ $item->title }}">
                                <img src="{{ $item->thumbnail ?: $item->featured_image ?: 'https://images.unsplash.com/photo-1495020689067-958852a7765e?w=600&auto=format&fit=crop&q=80' }}" alt="{{ $item->title }}" loading="lazy">
                                <span class="cyber-badge" style="position:absolute; top:10px; left:10px; background:rgba(15,23,42,0.8); color:#fff; border-color:transparent; font-size:9.5px;">
                                    {{ $block['category']->name }}
                                </span>
                            </a>

                            <div class="bento-body">
                                <div style="display:flex; align-items:center; gap:6px; font-size:11px; color:var(--ds-text-muted); margin-bottom:4px;">
                                    <span>{{ $item->publish_date?->format('M d, Y') }}</span>
                                    <span>•</span>
                                    <span>{{ ceil(str_word_count(strip_tags($item->full_content)) / 180) }} {{ \App\Helpers\PortalLang::t('min_read') }}</span>
                                </div>

                                <h3 class="bento-headline">
                                    <a href="{{ route('news.show', $item->slug) }}">
                                        {{ $item->title }}
                                    </a>
                                </h3>

                                <p class="bento-excerpt">
                                    {{ \Illuminate\Support\Str::limit($item->short_description, 110) }}
                                </p>

                                <div class="bento-footer">
                                    <a href="{{ route('news.show', $item->slug) }}" style="font-weight:750; color:var(--ds-crimson); text-decoration:none; display:inline-flex; align-items:center; gap:4px;">
                                        <span>{{ \App\Helpers\PortalLang::t('read_story') }}</span>
                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                    </a>

                                    <div style="display:flex; align-items:center; gap:4px;">
                                        <button type="button" class="card-mini-action-btn" onclick="copyStoryLink('{{ route('news.show', $item->slug) }}', '{{ e($item->title) }}')" title="Share link">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line></svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>

    <!-- ================= 6. FUTURISTIC INTELLIGENCE WIRE NEWSLETTER ================= -->
    <div class="tech-container">
        <section class="newsletter-terminal">
            <div style="position:relative; z-index:2; max-width:680px;">
                <span class="cyber-badge cyber-badge-cyan" style="margin-bottom:12px;">
                    {{ \App\Helpers\PortalLang::t('newsletter_badge') }}
                </span>

                <h2 style="font-size:clamp(24px, 3.2vw, 36px); font-weight:900; line-height:1.2; letter-spacing:-0.5px; margin:8px 0 12px;">
                    {{ \App\Helpers\PortalLang::t('newsletter_heading') }}
                </h2>

                <p style="font-size:14.5px; color:#cbd5e1; line-height:1.6; margin-bottom:24px;">
                    {{ \App\Helpers\PortalLang::t('newsletter_desc') }}
                </p>

                <form id="techNewsletterForm" onsubmit="handleNewsletterSubmit(event)">
                    <div class="newsletter-input-group">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-left:8px;"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        <input type="email" id="techNewsletterEmail" placeholder="{{ \App\Helpers\PortalLang::t('newsletter_placeholder') }}" required aria-label="{{ \App\Helpers\PortalLang::t('your_email') }}">
                        <button type="submit" class="btn-primary-tech" style="padding:8px 18px; font-size:13px;">
                            <span>{{ \App\Helpers\PortalLang::t('footer_subscribe_btn') }}</span>
                        </button>
                    </div>
                    <div id="newsletterSuccessMsg" style="display:none; font-size:12.5px; color:#10b981; font-weight:700; margin-top:10px;">
                        {{ \App\Helpers\PortalLang::t('newsletter_success') }}
                    </div>
                </form>
            </div>
        </section>
    </div>

@endsection

@push('scripts')
<script>
// 1. Live IST Clock in Broadcast Deck
function updateLiveTickerClock() {
    const el = document.getElementById('liveTickerClock');
    if (!el) return;
    const now = new Date();
    const hrs = String(now.getHours()).padStart(2, '0');
    const mins = String(now.getMinutes()).padStart(2, '0');
    const secs = String(now.getSeconds()).padStart(2, '0');
    el.innerText = `${hrs}:${mins}:${secs} IST`;
}
setInterval(updateLiveTickerClock, 1000);

// 2. Audio Dispatch Preview (Neural Kokoro TTS + Indic NLP)
let dispatchAudio = null;
let isSpeakingBrief = false;
const audioBtn = document.getElementById('listenDailyBriefBtn');
if (audioBtn) {
    audioBtn.addEventListener('click', () => {
        if (isSpeakingBrief && dispatchAudio) {
            dispatchAudio.pause();
            dispatchAudio.currentTime = 0;
            isSpeakingBrief = false;
            updateAudioBtnState(false);
            if (window.speechSynthesis) window.speechSynthesis.cancel();
            return;
        }

        const title = audioBtn.getAttribute('data-title') || '';
        const summary = audioBtn.getAttribute('data-summary') || '';
        const pageLang = "{{ $language ?? 'en' }}";
        
        let textToSpeak = '';
        if (pageLang === 'hi') {
            textToSpeak = `आदिवासी समाचार मुख्य समाचार। ${title}। ${summary}`;
        } else {
            textToSpeak = `Baaz ki Nazar Morning Intelligence. Today's Lead Story: ${title}. ${summary}`;
        }

        if (window.showToast) window.showToast('Generating neural audio dispatch...', 'info');
        updateAudioBtnState(true);
        isSpeakingBrief = true;

        const streamUrl = `{{ route('api.tts-stream') }}?lang=${encodeURIComponent(pageLang)}&text=${encodeURIComponent(textToSpeak)}`;
        
        if (!dispatchAudio) {
            dispatchAudio = new Audio();
        }

        dispatchAudio.src = streamUrl;
        dispatchAudio.onended = () => {
            isSpeakingBrief = false;
            updateAudioBtnState(false);
        };
        dispatchAudio.onerror = () => {
            // Fallback to browser synthesis if neural service is offline
            if ('speechSynthesis' in window) {
                const utterance = new SpeechSynthesisUtterance(textToSpeak);
                utterance.lang = pageLang === 'hi' ? 'hi-IN' : 'en-US';
                utterance.onend = () => { isSpeakingBrief = false; updateAudioBtnState(false); };
                utterance.onerror = () => { isSpeakingBrief = false; updateAudioBtnState(false); };
                window.speechSynthesis.speak(utterance);
            } else {
                isSpeakingBrief = false;
                updateAudioBtnState(false);
                if (window.showToast) window.showToast('Audio playback failed.', 'error');
            }
        };

        dispatchAudio.play().catch(e => {
            console.warn('Audio play error, falling back:', e);
            if ('speechSynthesis' in window) {
                const utterance = new SpeechSynthesisUtterance(textToSpeak);
                utterance.lang = pageLang === 'hi' ? 'hi-IN' : 'en-US';
                utterance.onend = () => { isSpeakingBrief = false; updateAudioBtnState(false); };
                utterance.onerror = () => { isSpeakingBrief = false; updateAudioBtnState(false); };
                window.speechSynthesis.speak(utterance);
            } else {
                isSpeakingBrief = false;
                updateAudioBtnState(false);
            }
        });
    });
}

function updateAudioBtnState(playing) {
    const icon = document.getElementById('briefPlayIcon');
    if (!icon) return;
    if (playing) {
        icon.innerHTML = '<rect x="6" y="4" width="4" height="16"></rect><rect x="14" y="4" width="4" height="16"></rect>';
    } else {
        icon.innerHTML = '<polygon points="5 3 19 12 5 21 5 3"></polygon>';
    }
}

// 3. Quick Copy Link Helper with Toast
window.copyStoryLink = function(url, title) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url).then(() => {
            if (window.showToast) {
                window.showToast(`Copied link: ${title.slice(0, 32)}...`, 'success');
            } else {
                alert('Copied link to clipboard!');
            }
        }).catch(() => fallbackCopy(url));
    } else {
        fallbackCopy(url);
    }
};

function fallbackCopy(url) {
    const t = document.createElement('textarea');
    t.value = url;
    document.body.appendChild(t);
    t.select();
    try {
        document.execCommand('copy');
        if (window.showToast) window.showToast('Article link copied to clipboard!', 'success');
    } catch (e) {
        prompt('Copy story link:', url);
    }
    document.body.removeChild(t);
}

// 4. Interactive Newsletter Submission
window.handleNewsletterSubmit = function(e) {
    e.preventDefault();
    const input = document.getElementById('techNewsletterEmail');
    const msg = document.getElementById('newsletterSuccessMsg');
    if (!input || !input.value) return;

    if (msg) msg.style.display = 'block';
    if (window.showToast) window.showToast(@json(\App\Helpers\PortalLang::t('newsletter_toast')), 'success');
    input.value = '';
};
</script>
@endpush