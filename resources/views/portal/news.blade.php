@extends('layouts.portal')

@section('title', ($news->meta_title ?: $news->title).' | ' . \App\Helpers\PortalLang::t('brand_name'))
@section('description', $news->meta_description ?: $news->short_description)

@section('content')

    <!-- Breadcrumb -->
    <nav style="display:flex; align-items:center; gap:8px; font-size:12px; color:var(--text-muted); margin-bottom:20px;">
        <a href="{{ route('home') }}" style="color:var(--text-muted);">{{ \App\Helpers\PortalLang::t('nav_home') }}</a>
        <span>/</span>
        @if($news->category)
            <a href="{{ route('category.show', $news->category->slug) }}" style="color:var(--text-muted); text-transform:uppercase;">{{ $news->category->name }}</a>
            <span>/</span>
        @endif
        <span style="color:var(--brand-color); font-weight:600;">{{ \App\Helpers\PortalLang::t('story_details') }}</span>
    </nav>

    <div id="articleMainGrid" class="article-layout-grid">
        <!-- Left: Article Content -->
        <article id="articleContentCard" style="background:var(--card-bg); border:1px solid var(--border-color); border-radius:var(--radius-md); padding:clamp(20px, 4vw, 44px); box-shadow:var(--shadow-sm);">
            
            <!-- Category and Date Kicker & Live Stats Pill -->
            <div class="kicker" style="margin-bottom:12px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                    <span>{{ $news->category?->name ?? \App\Helpers\PortalLang::t('news_label') }}</span>
                    @if($news->subCategory)
                        <span style="color:var(--text-muted)">• {{ $news->subCategory->name }}</span>
                    @endif
                    <span class="kicker-time">• {{ $news->publish_date?->format('F d, Y • h:i A') }}</span>
                </div>

                <!-- Top Live Metrics Badge -->
                <div class="live-metrics-pill" style="display:inline-flex; align-items:center; gap:12px; font-size:12.5px; background:var(--page-bg); padding:6px 15px; border-radius:99px; border:1px solid var(--border-color); color:var(--text-muted); font-weight:600; box-shadow:0 1px 3px rgba(0,0,0,0.04);">
                    <span style="display:inline-flex; align-items:center; gap:6px;" title="Live Total Article Views">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--text-muted);"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        <span><strong class="liveViewsCountVal" style="color:var(--text-main); font-weight:700;">{{ number_format($news->view_count) }}</strong> {{ \App\Helpers\PortalLang::t('views') }}</span>
                    </span>
                    <span style="color:#cbd5e1; font-weight:400;">•</span>
                    <span style="display:inline-flex; align-items:center; gap:6px;" title="Live Total Article Shares">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--brand-color)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line></svg>
                        <span><strong class="liveSharesCountVal" style="color:var(--text-main); font-weight:700;">{{ number_format($news->share_count) }}</strong> {{ \App\Helpers\PortalLang::t('shares') }}</span>
                    </span>
                </div>
            </div>

            <!-- Main Headline -->
            <h1 style="font-family:'Playfair Display', Georgia, serif; font-size:clamp(28px, 4.2vw, 44px); line-height:1.15; font-weight:800; color:var(--text-main); margin-bottom:14px;">
                {{ $news->title }}
            </h1>

            <!-- Subtitle -->
            @if($news->subtitle)
                <p style="font-size:18px; color:var(--text-muted); line-height:1.5; margin-bottom:14px; font-weight:500;">
                    {{ $news->subtitle }}
                </p>
            @endif

            <!-- ================= ARTICLE TAGS (TOP) ================= -->
            <div style="display:flex; flex-wrap:wrap; gap:8px; align-items:center; margin-bottom:18px;">
                <span style="font-size:12px; font-weight:800; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.5px; display:inline-flex; align-items:center; gap:4px;">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
                    {{ \App\Helpers\PortalLang::t('tags_label') }}
                </span>
                @if($news->tags->isNotEmpty())
                    @foreach($news->tags as $tag)
                        <a href="{{ route('search', ['q' => $tag->name]) }}" class="trending-tag">#{{ $tag->name }}</a>
                    @endforeach
                @else
                    <a href="{{ route('search', ['q' => $news->category?->name ?? 'News']) }}" class="trending-tag">#{{ $news->category?->name ?? 'Headlines' }}</a>
                @endif
            </div>

            <!-- ================= ADVANCED READING & ACCESSIBILITY TOOLBAR ================= -->
            <div class="tts-toolbar-card" style="background:var(--page-bg); border:1px solid var(--border-color); border-radius:var(--radius-md); padding:12px 18px; margin-bottom:24px; box-shadow:var(--shadow-sm);">
                
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
                    <!-- 1. Text-to-Speech Player Controls (6 Languages Supported) -->
                    <div style="display:flex; align-items:center; flex-wrap:wrap; gap:8px;">
                        <!-- Primary Play/Pause Button -->
                        <button id="ttsPlayBtn" type="button" class="tts-action-btn" style="background:var(--brand-color); color:#fff; border:none; padding:8px 16px; border-radius:6px; font-size:12.5px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:8px; transition:all 0.2s;">
                            <span id="ttsPlayIcon" style="display:inline-flex; align-items:center;">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon><path d="M15.54 8.46a5 5 0 0 1 0 7.07"></path><path d="M19.07 4.93a10 10 0 0 1 0 14.14"></path></svg>
                            </span>
                            <span id="ttsPlayText">{{ \App\Helpers\PortalLang::t('listen_to_story') }}</span>
                        </button>

                        <!-- Previous Sentence -->
                        <button id="ttsPrevBtn" type="button" title="Previous sentence" style="display:none; background:var(--card-bg); border:1px solid var(--border-color); color:var(--text-main); padding:8px 10px; border-radius:6px; font-size:12px; font-weight:600; cursor:pointer; align-items:center;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="19 20 9 12 19 4 19 20"></polygon><line x1="5" y1="19" x2="5" y2="5"></line></svg>
                        </button>

                        <!-- Next Sentence -->
                        <button id="ttsNextBtn" type="button" title="Next sentence" style="display:none; background:var(--card-bg); border:1px solid var(--border-color); color:var(--text-main); padding:8px 10px; border-radius:6px; font-size:12px; font-weight:600; cursor:pointer; align-items:center;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 4 15 12 5 20 5 4"></polygon><line x1="19" y1="5" x2="19" y2="19"></line></svg>
                        </button>

                        <!-- Stop Button -->
                        <button id="ttsStopBtn" type="button" title="Stop audio" style="display:none; background:var(--card-bg); border:1px solid var(--border-color); color:var(--text-muted); padding:8px 12px; border-radius:6px; font-size:12px; font-weight:600; cursor:pointer; align-items:center; gap:5px;">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2"></rect></svg>
                            <span>{{ \App\Helpers\PortalLang::t('stop_audio') }}</span>
                        </button>

                        <!-- Speed Rate Selector -->
                        <select id="ttsRateSelect" title="Audio Speed / गति" style="background:var(--card-bg); border:1px solid var(--border-color); padding:7px 8px; border-radius:6px; font-size:12px; font-weight:600; color:var(--text-main); cursor:pointer;">
                            <option value="0.85">0.85x</option>
                            <option value="1" selected>1.0x</option>
                            <option value="1.25">1.25x</option>
                            <option value="1.5">1.5x</option>
                            <option value="1.75">1.75x</option>
                        </select>
                    </div>

                <!-- 2. Font Sizer & Focus Mode -->
                <div style="display:flex; align-items:center; gap:8px;">
                    <!-- Font Size Controls -->
                    <div style="display:inline-flex; background:var(--card-bg); border:1px solid var(--border-color); border-radius:6px; overflow:hidden;">
                        <button id="fontDecBtn" type="button" title="Decrease font size" style="border:none; background:none; padding:6px 10px; font-size:12px; font-weight:700; cursor:pointer; color:var(--text-muted); border-right:1px solid var(--border-color);">A-</button>
                        <button id="fontResetBtn" type="button" title="Reset font size" style="border:none; background:none; padding:6px 10px; font-size:12px; font-weight:700; cursor:pointer; color:var(--text-main); border-right:1px solid var(--border-color);">A</button>
                        <button id="fontIncBtn" type="button" title="Increase font size" style="border:none; background:none; padding:6px 10px; font-size:12px; font-weight:700; cursor:pointer; color:var(--text-muted);">A+</button>
                    </div>

                    <!-- Reading Mode (Focus Mode) Toggle -->
                    <button id="focusModeBtn" type="button" title="Toggle distraction-free reading mode" style="background:var(--card-bg); border:1px solid var(--border-color); color:var(--text-main); padding:6px 12px; border-radius:6px; font-size:12px; font-weight:600; cursor:pointer; display:inline-flex; align-items:center; gap:6px;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                        <span id="focusModeLabel">{{ \App\Helpers\PortalLang::t('focus_view') }}</span>
                    </button>
                </div>
            </div>

            <!-- Live Audio Progress Bar (Shows smoothly when reading) -->
            <div id="ttsProgressContainer" style="display:none; margin-top:12px; padding-top:10px; border-top:1px dashed var(--border-color);">
                <div style="display:flex; justify-content:space-between; align-items:center; font-size:11.5px; color:var(--text-muted); margin-bottom:5px;">
                    <span id="ttsCurrentSentenceLabel" style="display:flex; align-items:center; gap:6px;">
                        <span class="tts-soundwave" id="ttsSoundWave" style="display:inline-flex;">
                            <span></span><span></span><span></span>
                        </span>
                        <span id="ttsStatusText">{{ \App\Helpers\PortalLang::t('reading_aloud') }}</span>
                    </span>
                    <span id="ttsPercentLabel" style="font-weight:700; color:var(--brand-color);">0%</span>
                </div>
                <div id="ttsProgressBarTrack" title="Click to jump in audio" style="width:100%; height:5px; background:var(--border-color); border-radius:99px; overflow:hidden; cursor:pointer;">
                    <div id="ttsProgressBarFill" style="width:0%; height:100%; background:var(--brand-color); border-radius:99px; transition:width 0.25s linear;"></div>
                </div>
            </div>
        </div>

            <!-- ================= FACT CHECK VERDICT CARD (IF FACT CHECK) ================= -->
            @if($news->is_fact_check)
                @php
                    $verdict = strtolower($news->fact_verdict ?: 'misleading');
                    $badgeBg = '#ef4444';
                    $badgeText = \App\Helpers\PortalLang::t('verdict_false');
                    if ($verdict === 'true') {
                        $badgeBg = '#10b981';
                        $badgeText = \App\Helpers\PortalLang::t('verdict_verified_true');
                    } elseif ($verdict === 'partly_true') {
                        $badgeBg = '#f59e0b';
                        $badgeText = \App\Helpers\PortalLang::t('verdict_partly_true');
                    } elseif ($verdict === 'misleading') {
                        $badgeBg = '#ea580c';
                        $badgeText = \App\Helpers\PortalLang::t('verdict_misleading');
                    }
                @endphp
                <div style="background:var(--page-bg); border:2px solid {{ $badgeBg }}; border-radius:var(--radius-md); padding:20px; margin-bottom:28px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                        <span style="font-size:12px; font-weight:800; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.5px; display:inline-flex; align-items:center; gap:6px;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="m9 12 2 2 4-4"></path></svg>
                            {{ \App\Helpers\PortalLang::t('fact_check_report') }}
                        </span>
                        <span style="background:{{ $badgeBg }}; color:#fff; font-size:12px; font-weight:900; padding:4px 12px; border-radius:4px;">
                            {{ $badgeText }}
                        </span>
                    </div>
                    @if($news->fact_claim)
                        <div style="margin-bottom:12px; font-size:14px; color:var(--text-main);">
                            <strong>{{ \App\Helpers\PortalLang::t('claim_investigated') }}</strong> "{{ $news->fact_claim }}"
                        </div>
                    @endif
                    <div style="font-size:13px; color:var(--text-muted); line-height:1.5;">
                        <strong>{{ \App\Helpers\PortalLang::t('verdict_summary') }}</strong> {{ \App\Helpers\PortalLang::t('verdict_summary_desc') }}
                    </div>
                    @if(!empty($news->fact_sources))
                        <div style="margin-top:12px; padding-top:10px; border-top:1px dashed var(--border-color); font-size:12px; color:var(--text-light);">
                            <strong>{{ \App\Helpers\PortalLang::t('primary_sources') }}</strong> {{ is_array($news->fact_sources) ? implode(', ', $news->fact_sources) : $news->fact_sources }}
                        </div>
                    @endif
                </div>
            @endif

            <!-- ================= AI ARTICLE SUMMARY (TL;DR) ================= -->
            @php
                $wordCount = str_word_count(strip_tags($news->full_content));
                $hasSummary = !empty($news->ai_summary) || $wordCount > 180;
            @endphp
            @if($hasSummary)
                <div style="background:linear-gradient(135deg, rgba(16, 185, 129, 0.10) 0%, rgba(52, 211, 153, 0.08) 100%); border:1px solid rgba(16, 185, 129, 0.35); border-radius:var(--radius-md); padding:18px 22px; margin-bottom:28px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; cursor:pointer;" onclick="document.getElementById('aiSummaryBody').classList.toggle('hidden');">
                        <div style="display:flex; align-items:center; gap:8px;">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="var(--blue-accent)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.9 5.8a2 2 0 0 1-1.3 1.3L3 12l5.8 1.9a2 2 0 0 1 1.3 1.3L12 21l1.9-5.8a2 2 0 0 1 1.3-1.3L21 12l-5.8-1.9a2 2 0 0 1-1.3-1.3L12 3z"/></svg>
                            <strong style="font-size:14px; color:var(--blue-accent); letter-spacing:0.3px;">{{ \App\Helpers\PortalLang::t('ai_takeaways') }}</strong>
                        </div>
                        <span style="font-size:11.5px; color:var(--blue-accent); font-weight:700; display:inline-flex; align-items:center; gap:5px;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                            {{ \App\Helpers\PortalLang::t('quick_read_30s') }}
                        </span>
                    </div>
                    <div id="aiSummaryBody" style="margin-top:12px; font-size:14px; color:var(--text-main); line-height:1.65; border-top:1px solid rgba(16, 185, 129, 0.25); padding-top:10px;">
                        @if(!empty($news->ai_summary))
                            {!! nl2br(e($news->ai_summary)) !!}
                        @else
                            <ul style="margin:0; padding-left:20px; display:flex; flex-direction:column; gap:6px;">
                                <li>{{ $news->short_description ?: 'Key developments and investigative analysis reported on ground.' }}</li>
                                <li>Focuses on community perspectives, official responses, and verified context.</li>
                                <li>Read the complete report below for full quotes, evidence, and timeline breakdowns.</li>
                            </ul>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Featured Image -->
            @if($news->featured_image || $news->thumbnail)
                <div style="margin-bottom:28px; border-radius:var(--radius-md); overflow:hidden; background:#e2e8f0;">
                    <img src="{{ $news->featured_image ?: $news->thumbnail }}" alt="{{ $news->title }}" style="width:100%; max-height:480px; object-fit:cover;">
                </div>
            @endif

            <!-- Full Article Body -->
            <div id="articleBodyText" style="font-family:'Merriweather', Georgia, serif; font-size:17.5px; line-height:1.85; color:var(--text-main);" class="article-rich-text">
                @php
                    $body = (string) $news->full_content;
                    if (!preg_match('/<\/?(p|div|br|ul|ol|h[1-6]|blockquote|table)\b/i', $body)) {
                        $body = nl2br(e($body));
                    }
                @endphp
                {!! \App\Support\EmbedRenderer::render($body) !!}
            </div>

            <!-- ================= SOCIAL SHARE BAR ================= -->
            <div style="margin-top:36px; padding:20px 0; border-top:1px solid var(--border-color); border-bottom:1px solid var(--border-color); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
                <span style="font-size:13px; font-weight:800; color:var(--text-main); text-transform:uppercase; display:inline-flex; align-items:center; gap:6px;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line></svg>
                    {{ \App\Helpers\PortalLang::t('share_this_story') }}
                </span>
                <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                    <!-- WhatsApp -->
                    <button type="button" onclick="shareToPlatform('whatsapp')" style="background:#25D366; color:#fff; border:none; padding:7px 13px; border-radius:6px; font-size:12.5px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:6px;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2zm5.78 14.23c-.24.67-1.39 1.29-1.92 1.37-.5.08-1.15.11-3.72-.95-3.28-1.36-5.4-4.69-5.56-4.91-.16-.22-1.33-1.77-1.33-3.38 0-1.61.84-2.4 1.14-2.73.3-.33.65-.41.87-.41.22 0 .43.01.62.02.2.01.47-.08.73.56.27.67.92 2.25 1 2.41.08.16.14.36.03.58-.11.22-.16.36-.33.56-.16.2-.35.45-.5.6-.16.16-.33.34-.14.67.19.33.84 1.39 1.8 2.25 1.24 1.1 2.29 1.45 2.62 1.61.33.16.52.14.71-.08.19-.22.82-.95 1.04-1.28.22-.33.43-.27.73-.16.3.11 1.91.9 2.24 1.06.33.16.55.25.63.38.08.14.08.82-.16 1.49z"/></svg>
                        WhatsApp
                    </button>
                    <!-- Facebook -->
                    <button type="button" onclick="shareToPlatform('facebook')" style="background:#1877F2; color:#fff; border:none; padding:7px 13px; border-radius:6px; font-size:12.5px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:6px;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        Facebook
                    </button>
                    <!-- X / Twitter -->
                    <button type="button" onclick="shareToPlatform('twitter')" style="background:#070D0B; color:#fff; border:none; padding:7px 13px; border-radius:6px; font-size:12.5px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:6px;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        Post
                    </button>
                    <!-- LinkedIn -->
                    <button type="button" onclick="shareToPlatform('linkedin')" style="background:#0A66C2; color:#fff; border:none; padding:7px 13px; border-radius:6px; font-size:12.5px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:6px;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                        LinkedIn
                    </button>
                    <!-- Copy Link -->
                    <button type="button" onclick="copyArticleLink()" style="background:var(--page-bg); border:1px solid var(--border-color); color:var(--text-main); padding:7px 13px; border-radius:6px; font-size:12.5px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:6px;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
                        {{ \App\Helpers\PortalLang::t('copy_link') }}
                    </button>
                </div>
            </div>

            <!-- ================= METRICS ROW ================= -->
            <div style="margin-top:20px; padding:12px 0; display:flex; justify-content:flex-end; align-items:center; flex-wrap:wrap; gap:14px;">
                <!-- Views & Shares Count -->
                <div class="live-metrics-pill" style="display:inline-flex; align-items:center; gap:12px; font-size:12.5px; background:var(--page-bg); padding:7px 16px; border-radius:8px; border:1px solid var(--border-color); color:var(--text-muted); font-weight:600; box-shadow:var(--shadow-sm);">
                    <!-- Views Count -->
                    <span style="display:inline-flex; align-items:center; gap:6px;" title="Live Total Article Views">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--text-muted);"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        <span><strong class="liveViewsCountVal" style="color:var(--text-main); font-weight:700;">{{ number_format($news->view_count) }}</strong> {{ \App\Helpers\PortalLang::t('views') }}</span>
                    </span>
                    <span style="color:#cbd5e1;">•</span>
                    <!-- Shares Count -->
                    <span style="display:inline-flex; align-items:center; gap:6px;" title="Live Total Article Shares">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--brand-color)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line></svg>
                        <span><strong class="liveSharesCountVal" style="color:var(--text-main); font-weight:700;">{{ number_format($news->share_count) }}</strong> {{ \App\Helpers\PortalLang::t('shares') }}</span>
                    </span>
                </div>
            </div>

            <!-- ================= AUTHOR BIOGRAPHY CARD ================= -->
            @if($news->author || $news->reporter)
                @php
                    $authorPerson = $news->author ?? $news->reporter;
                @endphp
                <div style="margin-top:20px; background:var(--card-bg); border:1px solid var(--border-color); border-radius:var(--radius-md); padding:22px; display:flex; gap:18px; align-items:flex-start; box-shadow:var(--shadow-sm);">
                    <div style="width:56px; height:56px; border-radius:50%; background:var(--brand-color); color: #fff; display:flex; align-items:center; justify-content:center; font-size:22px; font-weight:900; flex-shrink:0;">
                        {{ strtoupper(substr($authorPerson->name, 0, 1)) }}
                    </div>
                    <div style="flex:1;">
                        <h4 style="font-size:16.5px; font-weight:800; color:var(--text-main); margin-bottom:2px;">
                            {{ $authorPerson->name }}
                        </h4>
                        <div style="font-size:12px; color:var(--brand-color); font-weight:700;">
                            {{ $authorPerson->designation ?? \App\Helpers\PortalLang::t('senior_reporter') }}
                        </div>
                        <p style="font-size:13px; color:var(--text-muted); line-height:1.5; margin-top:8px;">
                            {{ $authorPerson->biography ?: 'Experienced media professional writing on national and international affairs for over 10 years.' }}
                        </p>
                    </div>
                </div>
            @endif

            <!-- Comments Section -->
            <section style="margin-top:44px; padding-top:28px; border-top:2px solid var(--border-color);">
                <div class="section-head" style="margin-top:0;">
                    <h2>{{ \App\Helpers\PortalLang::t('comments') }} ({{ $comments->count() }})</h2>
                </div>

                @if(session('status'))
                    <div style="background:#ecfdf5; border:1px solid #10b981; color:#065f46; padding:12px 16px; border-radius:6px; margin-bottom:16px; font-size:13.5px;">
                        {{ session('status') }}
                    </div>
                @endif

                @if($errors->any())
                    <div style="background:#fef2f2; border:1px solid #ef4444; color:#991b1b; padding:12px 16px; border-radius:6px; margin-bottom:16px; font-size:13.5px;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="post" action="{{ route('comments.store', $news->id) }}" class="article-comment-form" style="display:grid; gap:12px; background:var(--page-bg); padding:20px; border-radius:8px; border:1px solid var(--border-color); margin-bottom:28px;">
                    @csrf
                    <div class="comment-form-fields">
                        <input name="name" required maxlength="255" placeholder="{{ \App\Helpers\PortalLang::t('your_full_name') }}" value="{{ old('name') }}" style="width:100%; min-width:0; padding:10px 14px; border:1px solid var(--border-color); border-radius:6px; font-size:13.5px; background:var(--card-bg); color:var(--text-main);">
                        <input name="email" required type="email" maxlength="255" placeholder="{{ \App\Helpers\PortalLang::t('your_email') }}" value="{{ old('email') }}" style="width:100%; min-width:0; padding:10px 14px; border:1px solid var(--border-color); border-radius:6px; font-size:13.5px; background:var(--card-bg); color:var(--text-main);">
                    </div>
                    <textarea name="comment" required maxlength="1000" rows="3" placeholder="{{ \App\Helpers\PortalLang::t('comment_placeholder') }}" style="width:100%; min-width:0; padding:12px 14px; border:1px solid var(--border-color); border-radius:6px; font-size:13.5px; resize:vertical; background:var(--card-bg); color:var(--text-main);">{{ old('comment') }}</textarea>
                    <button type="submit" style="justify-self:start; background:var(--brand-color); color:#fff; border:none; padding:10px 20px; border-radius:6px; font-weight:700; font-size:13px; cursor:pointer;">
                        {{ \App\Helpers\PortalLang::t('submit_comment') }}
                    </button>
                </form>

                <div style="display:flex; flex-direction:column; gap:16px;">
                    @forelse($comments as $comment)
                        <div style="background:var(--page-bg); padding:16px; border-radius:8px; border:1px solid var(--border-color);">
                            <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
                                <strong style="font-size:14px; color:var(--text-main);">{{ $comment->name }}</strong>
                                <span style="font-size:11.5px; color:var(--text-light);">{{ $comment->created_at?->diffForHumans() }}</span>
                            </div>
                            <p style="font-size:14px; color:var(--text-muted); line-height:1.5;">{{ $comment->comment }}</p>
                        </div>
                    @empty
                        <p style="font-size:13.5px; color:var(--text-light); text-align:center; padding:16px 0;">{{ \App\Helpers\PortalLang::t('no_comments_yet') }}</p>
                    @endforelse
                </div>
            </section>
        </article>

        <!-- Right: Related Stories Column -->
        <aside id="articleSidebar">
            <h3 class="related-heading">{{ \App\Helpers\PortalLang::t('related_stories') }}</h3>

            <div class="related-compact-list">
                @forelse($relatedNews as $item)
                    <article class="hero-compact-card">
                        <a href="{{ route('news.show', $item->slug) }}" class="hero-compact-thumb" aria-label="{{ $item->title }}">
                            <img src="{{ $item->thumbnail ?: $item->featured_image ?: 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=400&auto=format&fit=crop&q=80' }}" alt="{{ $item->title }}" loading="lazy">
                        </a>

                        <div class="hero-compact-info">
                            <span class="hero-compact-cat">
                                {{ $item->category?->display_name ?? $item->category?->name ?? \App\Helpers\PortalLang::t('news_label') }}
                            </span>

                            <h3 class="hero-compact-title">
                                <a href="{{ route('news.show', $item->slug) }}">{{ $item->title }}</a>
                            </h3>

                            <span class="hero-compact-time">
                                {{ $item->publish_date?->diffForHumans() ?? \App\Helpers\PortalLang::t('recent') }}
                            </span>
                        </div>
                    </article>
                @empty
                    <p style="font-size:13px; color:var(--text-light);">{{ \App\Helpers\PortalLang::t('no_articles_found') }}</p>
                @endforelse
            </div>
        </aside>
    </div>

@endsection

@push('head')
<style>
    /* Responsive Article Grid Layout (WCAG 2.2 Reflow compliant) */
    .article-layout-grid {
        display: grid;
        grid-template-columns: minmax(0, 2.2fr) minmax(280px, 1fr);
        gap: 36px;
        align-items: start;
    }
    @media (max-width: 991px) {
        .article-layout-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 24px;
        }
        #articleContentCard,
        #articleSidebar {
            min-width: 0;
            max-width: 100%;
        }
    }
    .comment-form-fields {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 12px;
    }

    /* Audio Equalizer Waveform */
    .tts-soundwave {
        display: inline-flex;
        align-items: flex-end;
        gap: 2.5px;
        height: 13px;
        margin-right: 4px;
    }
    .tts-soundwave span {
        width: 2.5px;
        background: var(--brand-color);
        border-radius: 2px;
        animation: ttsSoundWaveAnim 0.8s ease-in-out infinite alternate;
    }
    .tts-soundwave span:nth-child(1) { height: 4px; animation-delay: 0.1s; }
    .tts-soundwave span:nth-child(2) { height: 12px; animation-delay: 0.35s; }
    .tts-soundwave span:nth-child(3) { height: 7px; animation-delay: 0.2s; }
    @keyframes ttsSoundWaveAnim {
        0% { height: 3px; opacity: 0.5; }
        100% { height: 13px; opacity: 1; }
    }
    .tts-soundwave.paused span {
        animation-play-state: paused;
        opacity: 0.4;
    }

    /* Active Spoken Sentence Highlight */
    .tts-highlight-active {
        background-color: rgba(245, 158, 11, 0.28);
        border-radius: 4px;
        padding: 2px 4px;
        transition: background-color 0.25s ease;
        box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.15);
    }
    [data-theme="dark"] .tts-highlight-active,
    body.dark-theme .tts-highlight-active {
        background-color: rgba(245, 158, 11, 0.35);
        color: #fef3c7;
    }

    .tts-action-btn:hover {
        opacity: 0.92;
        transform: translateY(-1px);
    }
    .tts-action-btn:active {
        transform: translateY(0);
    }

    /* ================= COMPREHENSIVE MOBILE VIEW OPTIMIZATIONS ================= */
    @media (max-width: 768px) {
        #articleContentCard {
            padding: 16px 14px !important;
            border-radius: 14px !important;
        }
        .tts-toolbar-card {
            padding: 12px 14px !important;
        }
        .tts-action-btn,
        #ttsRateSelect,
        #focusModeBtn,
        #ttsPrevBtn,
        #ttsNextBtn,
        #ttsStopBtn,
        #fontDecBtn,
        #fontResetBtn,
        #fontIncBtn {
            min-height: 36px;
        }
        #fontDecBtn,
        #fontResetBtn,
        #fontIncBtn {
            min-width: 34px;
        }
        .article-rich-text {
            font-size: 16.5px !important;
            line-height: 1.78 !important;
        }
        .article-rich-text img {
            border-radius: 10px;
            margin: 16px 0;
            max-width: 100% !important;
            height: auto !important;
        }
        .article-rich-text table {
            display: block;
            width: 100% !important;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .article-rich-text iframe {
            max-width: 100% !important;
            aspect-ratio: 16/9;
            height: auto !important;
        }
        .article-rich-text blockquote {
            padding: 14px 16px !important;
            margin: 18px 0 !important;
            font-size: 16px !important;
        }
        #articleSidebar {
            margin-top: 10px;
        }
        .article-comment-form {
            padding: 14px !important;
        }
        .comment-form-fields {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 480px) {
        .kicker {
            font-size: 11.5px !important;
        }
        .live-metrics-pill {
            font-size: 11px !important;
            padding: 4px 10px !important;
        }
    }

    /* ================= RELATED STORIES (same card design as the home page) ================= */
    #articleSidebar {
        position: sticky;
        top: 76px;
        align-self: start;
    }
    .related-heading {
        font-size: 17px;
        font-weight: 800;
        color: var(--text-main);
        margin-bottom: 14px;
        padding-left: 12px;
        border-left: 4px solid var(--brand-color);
        line-height: 1.2;
    }
    .related-compact-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    @media (max-width: 991px) {
        #articleSidebar {
            position: static;
        }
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
        overflow-wrap: anywhere;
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


    .article-rich-text p { margin: 0 0 1.15em; }
    .article-rich-text h2 { font-size: 1.45em; line-height: 1.3; font-weight: 800; margin: 1.6em 0 .6em; }
    .article-rich-text h3 { font-size: 1.2em; line-height: 1.3; font-weight: 800; margin: 1.4em 0 .5em; }
    .article-rich-text ul, .article-rich-text ol { margin: 0 0 1.15em; padding-left: 1.5em; }
    .article-rich-text li { margin-bottom: .4em; }
    .article-rich-text blockquote { margin: 1.4em 0; padding: 12px 18px; border-left: 4px solid var(--brand-color); background: var(--page-bg); font-style: italic; }
    .article-rich-text a { color: var(--brand-color); text-decoration: underline; text-underline-offset: 3px; }
    .article-rich-text img { display: block; max-width: 100%; height: auto; margin: 1.4em auto; border-radius: 10px; }

    .article-rich-text .embed-block { margin: 1.6em 0; }
    .embed-frame { position: relative; width: 100%; aspect-ratio: 16 / 9; border-radius: 12px; overflow: hidden; background: #000; }
    .article-rich-text .embed-frame iframe { position: absolute; inset: 0; width: 100%; height: 100% !important; max-width: none !important; aspect-ratio: auto !important; border: 0; }
    .embed-frame.embed-tall { aspect-ratio: auto; height: 600px; max-width: 520px; margin: 0 auto; background: transparent; }
    .embed-twitter, .embed-instagram { display: flex; justify-content: center; }
    .article-rich-text .embed-block blockquote { border: 0; background: none; padding: 0; margin: 0 auto; font-style: normal; }
    .embed-twitter .twitter-tweet { margin: 0 auto !important; }
</style>
@endpush

@push('scripts')
<script>
    // ================= 1. MULTI-LANGUAGE HIGH-FIDELITY TTS ENGINE =================
    const ttsPlayBtn = document.getElementById('ttsPlayBtn');
    const ttsStopBtn = document.getElementById('ttsStopBtn');
    const ttsPrevBtn = document.getElementById('ttsPrevBtn');
    const ttsNextBtn = document.getElementById('ttsNextBtn');
    const ttsPlayText = document.getElementById('ttsPlayText');
    const ttsPlayIcon = document.getElementById('ttsPlayIcon');
    const ARTICLE_LANG = @json($news->language ?? 'en');
    const ttsRateSelect = document.getElementById('ttsRateSelect');
    const ttsProgressContainer = document.getElementById('ttsProgressContainer');
    const ttsProgressBarFill = document.getElementById('ttsProgressBarFill');
    const ttsProgressBarTrack = document.getElementById('ttsProgressBarTrack');
    const ttsStatusText = document.getElementById('ttsStatusText');
    const ttsPercentLabel = document.getElementById('ttsPercentLabel');
    const ttsSoundWave = document.getElementById('ttsSoundWave');

    let currentAudio = null;
    let isPlayingAudio = false;
    let isPausedAudio = false;
    let currentSentenceIdx = 0;
    let articleSentences = [];
    let audioPreloadMap = new Map();

    // Multi-Language Config & UI Dictionaries
    const TTS_CONFIG = {
        en: {
            langTag: 'en-US',
            playLabel: 'Listen to Story',
            playingLabel: 'Playing...',
            pausedLabel: 'Paused',
            statusTemplate: 'Reading in English',
            completedText: 'Reading completed.'
        },
        hi: {
            langTag: 'hi-IN',
            playLabel: 'समाचार सुनें',
            playingLabel: 'चल रहा है...',
            pausedLabel: 'रुका हुआ',
            statusTemplate: 'हिन्दी में समाचार वाचन',
            completedText: 'समाचार वाचन समाप्त हुआ।'
        },
        gu: {
            langTag: 'gu-IN',
            playLabel: 'સમાચાર સાંભળો',
            playingLabel: 'વાંચન ચાલુ...',
            pausedLabel: 'અટકાવેલ',
            statusTemplate: 'ગુજરાતીમાં સમાચાર વાંચન',
            completedText: 'સમાચાર વાંચન પૂર્ણ થયું.'
        },
        mr: {
            langTag: 'mr-IN',
            playLabel: 'बातमी ऐका',
            playingLabel: 'सुरू आहे...',
            pausedLabel: 'थांबवले',
            statusTemplate: 'मराठीत बातमी वाचन',
            completedText: 'बातमी वाचन पूर्ण झाले.'
        },
        bn: {
            langTag: 'bn-IN',
            playLabel: 'খবর শুনুন',
            playingLabel: 'চলছে...',
            pausedLabel: 'স্থগিত',
            statusTemplate: 'বাংলায় সংবাদ পাঠ',
            completedText: 'সংবাদ পাঠ সমাপ্ত।'
        },
        ta: {
            langTag: 'ta-IN',
            playLabel: 'செய்தி கேளுங்கள்',
            playingLabel: 'இயங்குகிறது...',
            pausedLabel: 'நிறுத்தப்பட்டது',
            statusTemplate: 'தமிழில் செய்தி வாசிப்பு',
            completedText: 'செய்தி வாசிப்பு முடிந்தது.'
        }
    };

    const SVG_SPEAKER = `<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon><path d="M15.54 8.46a5 5 0 0 1 0 7.07"></path><path d="M19.07 4.93a10 10 0 0 1 0 14.14"></path></svg>`;
    const SVG_PAUSE = `<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="4" width="4" height="16" rx="1"></rect><rect x="14" y="4" width="4" height="16" rx="1"></rect></svg>`;
    const SVG_PLAY = `<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>`;

    // Extract and clean sentences from the headline and all article blocks
    function parseArticleSentences() {
        const sentences = [];
        const rawSegments = [];

        // 1. Headline & Subtitle
        const headline = @json($news->title ?? '');
        const subtitle = @json($news->subtitle ?? '');
        if (headline && typeof headline === 'string' && headline.trim().length > 1) rawSegments.push(headline.trim());
        if (subtitle && typeof subtitle === 'string' && subtitle.trim().length > 1) rawSegments.push(subtitle.trim());

        // 2. Article Body Blocks
        const bodyElem = document.getElementById('articleBodyText');
        if (bodyElem) {
            const blockNodes = bodyElem.querySelectorAll('p, h1, h2, h3, h4, h5, h6, li, blockquote');
            if (blockNodes && blockNodes.length > 0) {
                blockNodes.forEach(node => {
                    if (node.closest('.embed-block')) return;
                    const txt = (node.innerText || node.textContent || '').trim();
                    if (txt.length > 1) rawSegments.push(txt);
                });
            } else {
                const bodyText = (bodyElem.innerText || bodyElem.textContent || '').trim();
                if (bodyText.length > 1) rawSegments.push(bodyText);
            }
        }

        // 3. Sentence splitter (Devanagari danda, period, exclamation, question, newline)
        rawSegments.forEach(raw => {
            const chunks = raw.split(/([।॥.?!]|\n+)/);
            let sentenceBuffer = '';
            for (let i = 0; i < chunks.length; i++) {
                const chunk = chunks[i];
                if (!chunk) continue;
                if (/^[।॥.?!]$/.test(chunk)) {
                    sentenceBuffer += chunk;
                    const clean = sentenceBuffer.trim();
                    if (clean.length > 1) sentences.push(clean);
                    sentenceBuffer = '';
                } else if (/^\n+$/.test(chunk)) {
                    const clean = sentenceBuffer.trim();
                    if (clean.length > 1) sentences.push(clean);
                    sentenceBuffer = '';
                } else {
                    sentenceBuffer += chunk;
                }
            }
            if (sentenceBuffer.trim().length > 1) {
                sentences.push(sentenceBuffer.trim());
            }
        });

        // Filter and limit sentence lengths for smooth speech
        const result = [];
        sentences.forEach(s => {
            const cleaned = s.replace(/\s+/g, ' ').trim();
            if (cleaned.length > 1) {
                if (cleaned.length > 140) {
                    const subParts = cleaned.split(/([,;:—]|\s+(?:और|तथा|कि|लेकिन|પણ|આમ|आणि|এবং|மற்றும்|and|but|that)\s+)/);
                    let subBuf = '';
                    subParts.forEach(sp => {
                        if ((subBuf + sp).length > 120) {
                            if (subBuf.trim().length > 1) result.push(subBuf.trim());
                            subBuf = sp;
                        } else {
                            subBuf += sp;
                        }
                    });
                    if (subBuf.trim().length > 1) result.push(subBuf.trim());
                } else {
                    result.push(cleaned);
                }
            }
        });

        return result.length > 0 ? result : [headline || 'No article content available to read.'];
    }

    // Build audio stream URL using Laravel route helper
    function getAudioStreamUrl(text, lang) {
        const baseUrl = "{{ route('api.tts-stream') }}";
        return `${baseUrl}?lang=${encodeURIComponent(lang)}&text=${encodeURIComponent(text)}`;
    }

    // Preload next sentences for zero-gap playback
    function preloadNextSentences(idx, lang) {
        for (let i = 1; i <= 2; i++) {
            const nextIdx = idx + i;
            if (nextIdx < articleSentences.length) {
                const nextText = articleSentences[nextIdx];
                const nextUrl = getAudioStreamUrl(nextText, lang);
                if (!audioPreloadMap.has(nextUrl)) {
                    const pre = new Audio();
                    pre.preload = 'auto';
                    pre.src = nextUrl;
                    audioPreloadMap.set(nextUrl, pre);
                }
            }
        }
    }

    // Update UI language labels
    function updateTtsButtonLabels() {
        const langKey = ARTICLE_LANG || 'en';
        const cfg = TTS_CONFIG[langKey] || TTS_CONFIG.en;

        if (!isPlayingAudio && !isPausedAudio) {
            ttsPlayText.innerText = cfg.playLabel;
            ttsPlayIcon.innerHTML = SVG_SPEAKER;
        } else if (isPausedAudio) {
            ttsPlayText.innerText = cfg.pausedLabel;
            ttsPlayIcon.innerHTML = SVG_PLAY;
        } else {
            ttsPlayText.innerText = cfg.playingLabel;
            ttsPlayIcon.innerHTML = SVG_PAUSE;
        }
    }

    // Update Progress bar & counter
    function updateProgressUI(idx, total) {
        if (!ttsProgressContainer) return;
        ttsProgressContainer.style.display = 'block';

        const safeTotal = Math.max(1, total);
        const percent = Math.min(100, Math.round(((idx + 1) / safeTotal) * 100));
        ttsProgressBarFill.style.width = percent + '%';
        ttsPercentLabel.innerText = percent + '%';

        const langKey = ARTICLE_LANG || 'en';
        const cfg = TTS_CONFIG[langKey] || TTS_CONFIG.en;

        if (idx >= total) {
            ttsStatusText.innerText = cfg.completedText;
            if (ttsSoundWave) ttsSoundWave.classList.add('paused');
        } else {
            ttsStatusText.innerText = `${cfg.statusTemplate} (${idx + 1}/${total})`;
            if (ttsSoundWave) {
                if (isPausedAudio) ttsSoundWave.classList.add('paused');
                else ttsSoundWave.classList.remove('paused');
            }
        }
    }

    // Fallback Web Speech Synthesis
    function fallbackSpeak(text, lang, rate, onDone) {
        if (!('speechSynthesis' in window)) {
            if (onDone) onDone();
            return;
        }
        try {
            window.speechSynthesis.cancel();
            const utt = new SpeechSynthesisUtterance(text);
            utt.rate = rate || 1.0;
            const cfg = TTS_CONFIG[lang] || TTS_CONFIG.en;
            utt.lang = cfg.langTag || 'en-US';

            const voices = window.speechSynthesis.getVoices();
            if (voices && voices.length > 0) {
                const matchVoice = voices.find(v => v.lang.toLowerCase().replace('_', '-').startsWith(lang.toLowerCase())) 
                                || voices.find(v => v.lang.toLowerCase().includes(lang.toLowerCase()));
                if (matchVoice) utt.voice = matchVoice;
            }

            utt.onend = () => { if (onDone) onDone(); };
            utt.onerror = () => { if (onDone) onDone(); };
            window.speechSynthesis.speak(utt);
        } catch (e) {
            console.warn("SpeechSynthesis error:", e);
            if (onDone) onDone();
        }
    }

    // Speak single sentence sequentially using HTML5 Audio Stream with Web Speech fallback
    function speakSentence(idx) {
        if (currentAudio) {
            currentAudio.pause();
            currentAudio.onended = null;
            currentAudio.onerror = null;
            currentAudio = null;
        }
        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
        }

        if (idx >= articleSentences.length) {
            finishPlayback();
            return;
        }

        currentSentenceIdx = idx;
        const textToSpeak = articleSentences[idx];
        const langKey = ARTICLE_LANG || 'en';
        const speedRate = parseFloat(ttsRateSelect ? ttsRateSelect.value : 1.0);

        updateProgressUI(currentSentenceIdx, articleSentences.length);

        const streamUrl = getAudioStreamUrl(textToSpeak, langKey);
        
        let audio = audioPreloadMap.get(streamUrl);
        if (!audio) {
            audio = new Audio(streamUrl);
        }
        currentAudio = audio;
        currentAudio.playbackRate = speedRate;

        currentAudio.onended = () => {
            if (isPlayingAudio && !isPausedAudio) {
                speakSentence(currentSentenceIdx + 1);
            }
        };

        currentAudio.onerror = (e) => {
            console.warn("Audio stream error, falling back to Web Speech:", e);
            fallbackSpeak(textToSpeak, langKey, speedRate, () => {
                if (isPlayingAudio && !isPausedAudio) {
                    if (currentSentenceIdx + 1 < articleSentences.length) {
                        speakSentence(currentSentenceIdx + 1);
                    } else {
                        finishPlayback();
                    }
                }
            });
        };

        currentAudio.play()
            .then(() => {
                preloadNextSentences(idx, langKey);
            })
            .catch(err => {
                console.warn("HTML5 audio playback interrupted, using Web Speech fallback:", err);
                fallbackSpeak(textToSpeak, langKey, speedRate, () => {
                    if (isPlayingAudio && !isPausedAudio) {
                        if (currentSentenceIdx + 1 < articleSentences.length) {
                            speakSentence(currentSentenceIdx + 1);
                        } else {
                            finishPlayback();
                        }
                    }
                });
            });
    }

    function startPlayback() {
        if (currentAudio) {
            currentAudio.pause();
        }
        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
        }

        articleSentences = parseArticleSentences();
        isPlayingAudio = true;
        isPausedAudio = false;

        // Show auxiliary controls
        if (ttsStopBtn) ttsStopBtn.style.display = 'inline-flex';
        if (ttsPrevBtn) ttsPrevBtn.style.display = 'inline-flex';
        if (ttsNextBtn) ttsNextBtn.style.display = 'inline-flex';

        updateTtsButtonLabels();
        speakSentence(currentSentenceIdx);
    }

    function pausePlayback() {
        if (currentAudio) {
            currentAudio.pause();
        }
        if ('speechSynthesis' in window) {
            window.speechSynthesis.pause();
        }
        isPausedAudio = true;
        updateTtsButtonLabels();
        if (ttsSoundWave) ttsSoundWave.classList.add('paused');
    }

    function resumePlayback() {
        if (currentAudio && currentAudio.src) {
            currentAudio.play();
        } else if ('speechSynthesis' in window && window.speechSynthesis.paused) {
            window.speechSynthesis.resume();
        } else {
            speakSentence(currentSentenceIdx);
        }
        isPausedAudio = false;
        updateTtsButtonLabels();
        if (ttsSoundWave) ttsSoundWave.classList.remove('paused');
    }

    function stopPlayback() {
        if (currentAudio) {
            currentAudio.pause();
            currentAudio = null;
        }
        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
        }
        isPlayingAudio = false;
        isPausedAudio = false;
        currentSentenceIdx = 0;

        if (ttsStopBtn) ttsStopBtn.style.display = 'none';
        if (ttsPrevBtn) ttsPrevBtn.style.display = 'none';
        if (ttsNextBtn) ttsNextBtn.style.display = 'none';
        if (ttsProgressContainer) ttsProgressContainer.style.display = 'none';

        updateTtsButtonLabels();
    }

    function finishPlayback() {
        isPlayingAudio = false;
        isPausedAudio = false;
        currentSentenceIdx = 0;
        updateProgressUI(articleSentences.length, articleSentences.length);
        updateTtsButtonLabels();
        setTimeout(() => {
            if (!isPlayingAudio && ttsProgressContainer) {
                ttsProgressContainer.style.display = 'none';
                if (ttsStopBtn) ttsStopBtn.style.display = 'none';
                if (ttsPrevBtn) ttsPrevBtn.style.display = 'none';
                if (ttsNextBtn) ttsNextBtn.style.display = 'none';
            }
        }, 3500);
    }

    // Attach Event Listeners
    if (ttsPlayBtn) {
        ttsPlayBtn.addEventListener('click', () => {
            if (!isPlayingAudio) {
                startPlayback();
            } else if (isPausedAudio) {
                resumePlayback();
            } else {
                pausePlayback();
            }
        });

        if (ttsStopBtn) {
            ttsStopBtn.addEventListener('click', stopPlayback);
        }

        if (ttsPrevBtn) {
            ttsPrevBtn.addEventListener('click', () => {
                if (isPlayingAudio && currentSentenceIdx > 0) {
                    speakSentence(currentSentenceIdx - 1);
                }
            });
        }

        if (ttsNextBtn) {
            ttsNextBtn.addEventListener('click', () => {
                if (isPlayingAudio && currentSentenceIdx + 1 < articleSentences.length) {
                    speakSentence(currentSentenceIdx + 1);
                }
            });
        }

        if (ttsRateSelect) {
            ttsRateSelect.addEventListener('change', () => {
                const newSpeed = parseFloat(ttsRateSelect.value || 1.0);
                if (currentAudio) {
                    currentAudio.playbackRate = newSpeed;
                }
            });
        }

        if (ttsProgressBarTrack) {
            ttsProgressBarTrack.addEventListener('click', (e) => {
                if (!articleSentences || articleSentences.length === 0) return;
                const rect = ttsProgressBarTrack.getBoundingClientRect();
                const clickX = e.clientX - rect.left;
                const ratio = Math.max(0, Math.min(1, clickX / rect.width));
                const targetIdx = Math.floor(ratio * articleSentences.length);

                if (isPlayingAudio) {
                    speakSentence(targetIdx);
                } else {
                    currentSentenceIdx = targetIdx;
                    startPlayback();
                }
            });
        }
    }

    // ================= 2. FONT SIZING CONTROLS =================
    const fontSizes = [15.5, 17.5, 20.5];
    let currentFontIdx = 1; // 17.5px default
    const articleBody = document.getElementById('articleBodyText');

    document.getElementById('fontDecBtn').addEventListener('click', () => {
        if (currentFontIdx > 0) currentFontIdx--;
        applyFontSize();
    });
    document.getElementById('fontResetBtn').addEventListener('click', () => {
        currentFontIdx = 1;
        applyFontSize();
    });
    document.getElementById('fontIncBtn').addEventListener('click', () => {
        if (currentFontIdx < fontSizes.length - 1) currentFontIdx++;
        applyFontSize();
    });

    function applyFontSize() {
        if (articleBody) {
            articleBody.style.fontSize = fontSizes[currentFontIdx] + 'px';
            localStorage.setItem('article_font_size', currentFontIdx);
        }
    }
    const savedFont = localStorage.getItem('article_font_size');
    if (savedFont !== null) {
        currentFontIdx = parseInt(savedFont);
        applyFontSize();
    }

    // ================= 3. READING MODE (FOCUS VIEW) =================
    const focusBtn = document.getElementById('focusModeBtn');
    let isFocusMode = false;

    focusBtn.addEventListener('click', () => {
        const sidebar = document.getElementById('articleSidebar');
        const grid = document.getElementById('articleMainGrid');
        isFocusMode = !isFocusMode;
        if (isFocusMode) {
            sidebar.style.display = 'none';
            grid.style.gridTemplateColumns = '1fr';
            grid.style.maxWidth = '840px';
            grid.style.margin = '0 auto';
            focusBtn.style.background = 'var(--brand-color)';
            focusBtn.style.color = '#fff';
            focusBtn.innerHTML = `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg><span>${@json(\App\Helpers\PortalLang::t('exit_focus'))}</span>`;
        } else {
            sidebar.style.display = 'block';
            grid.style.gridTemplateColumns = '';
            grid.style.maxWidth = 'none';
            grid.style.margin = '0';
            focusBtn.style.background = 'var(--card-bg)';
            focusBtn.style.color = 'var(--text-main)';
            focusBtn.innerHTML = `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg><span id="focusModeLabel">${@json(\App\Helpers\PortalLang::t('focus_view'))}</span>`;
        }
    });

    // ================= 4. SOCIAL SHARE & REAL-TIME LIVE STATS =================
    function updateMetricsDisplay(data) {
        if (!data) return;
        const formattedViews = data.formatted_views || (data.view_count !== undefined ? Number(data.view_count).toLocaleString() : null);
        const formattedShares = data.formatted_shares || (data.share_count !== undefined ? Number(data.share_count).toLocaleString() : null);

        if (formattedViews) {
            document.querySelectorAll('.liveViewsCountVal').forEach(el => {
                if (el.innerText !== formattedViews) {
                    el.innerText = formattedViews;
                    el.style.transition = 'color 0.3s ease, transform 0.3s ease';
                    el.style.transform = 'scale(1.15)';
                    el.style.color = '#10b981';
                    setTimeout(() => {
                        el.style.transform = 'scale(1)';
                        el.style.color = 'var(--text-main)';
                    }, 350);
                }
            });
        }
        if (formattedShares) {
            document.querySelectorAll('.liveSharesCountVal').forEach(el => {
                if (el.innerText !== formattedShares) {
                    el.innerText = formattedShares;
                    el.style.transition = 'color 0.3s ease, transform 0.3s ease';
                    el.style.transform = 'scale(1.2)';
                    el.style.color = 'var(--brand-color)';
                    setTimeout(() => {
                        el.style.transform = 'scale(1)';
                        el.style.color = 'var(--text-main)';
                    }, 350);
                }
            });
        }
    }

    function incrementShareCount() {
        const shareBadges = document.querySelectorAll('.liveSharesCountVal');
        shareBadges.forEach(el => {
            const current = parseInt(el.innerText.replace(/,/g, ''), 10) || 0;
            el.innerText = (current + 1).toLocaleString();
            el.style.transition = 'transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), color 0.2s ease';
            el.style.transform = 'scale(1.25)';
            el.style.color = 'var(--brand-color)';
            setTimeout(() => {
                el.style.transform = 'scale(1)';
                el.style.color = 'var(--text-main)';
            }, 300);
        });

        fetch("{{ route('news.share', $news->id) }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data && data.success) {
                updateMetricsDisplay(data);
            }
        })
        .catch(err => console.debug('Share count sync error:', err));
    }

    function pollLiveArticleStats() {
        fetch("{{ route('api.news-stats', $news->id) }}", {
            headers: { 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            if (data && data.success) {
                updateMetricsDisplay(data);
            }
        })
        .catch(err => console.debug('Live stats sync error:', err));
    }

    // Auto-poll live reader views and shares every 12 seconds
    setInterval(pollLiveArticleStats, 12000);

    function shareToPlatform(platform) {
        const url = encodeURIComponent(window.location.href);
        const title = encodeURIComponent("{{ addslashes($news->title) }}");
        let shareUrl = '';

        if (platform === 'whatsapp') {
            shareUrl = `https://api.whatsapp.com/send?text=${title}%20${url}`;
        } else if (platform === 'facebook') {
            shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
        } else if (platform === 'twitter') {
            shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${title}`;
        } else if (platform === 'linkedin') {
            shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${url}`;
        }

        if (shareUrl) {
            incrementShareCount();
            window.open(shareUrl, '_blank', 'width=600,height=450');
        }
    }

    function copyArticleLink() {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(window.location.href);
        } else {
            const tempInput = document.createElement('input');
            tempInput.value = window.location.href;
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand('copy');
            document.body.removeChild(tempInput);
        }
        incrementShareCount();
        if (typeof showToast === 'function') {
            showToast(@json(\App\Helpers\PortalLang::t('link_copied')));
        }
    }
</script>
@endpush