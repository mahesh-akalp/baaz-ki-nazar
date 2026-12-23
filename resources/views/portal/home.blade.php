@extends('layouts.portal')

@section('title', \App\Helpers\PortalLang::t('home_meta_title'))

@push('head')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush

@section('content')

    <!-- ================= 1. HERO COMMAND DECK (BREAKING SPOTLIGHT & VELOCITY STREAM) ================= -->
    @php
        $mainHero = $heroNews ?? $latestNews->first();
        $lead = $mainHero ?? $heroNews ?? null;
        $used = collect([$lead?->id])->filter();

        // Right-hand list: the 5 latest published stories from any category, without the lead story.
        $listItems = collect($latestNews ?? [])
            ->reject(fn ($n) => $used->contains($n->id))
            ->take(5)->values();

        $moreUrl = route('category.show', ($categories ?? collect())->first()?->slug ?? 'national-news');

        $lang = $language ?? app()->getLocale();
        $ago = fn ($n) => $n->publish_date
            ? $n->publish_date->copy()->locale($lang)->diffForHumans()
            : \App\Helpers\PortalLang::t('recent');
        $catName = fn ($n) => $n->category?->display_name ?? \App\Helpers\PortalLang::t('news_label');
        $catSlug = fn ($n) => $n->category?->slug ?? 'default';
        $photo = fn ($n) => $n->thumbnail ?: $n->featured_image;
        $leadDate = $lead?->publish_date
            ? ($lang === 'en' ? $lead->publish_date->format('F j, Y') : \App\Helpers\PortalLang::formatDate($lead->publish_date, $lang))
            : null;
    @endphp

    <section id="heroDeck" class="hx-wrap">

        {{-- Header --}}
        <header class="hx-head">
            <span class="hx-bar"></span>
            <span class="hx-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
            </span>
            <div class="hx-headtext">
                <h1 class="hx-title">{{ \App\Helpers\PortalLang::t('section_breaking') }}</h1>
                <p class="hx-sub">{{ \App\Helpers\PortalLang::t('hero_sub') }}</p>
            </div>
        </header>

        <div class="hx-grid {{ $listItems->isEmpty() ? 'hx-single' : '' }}">

            {{-- Lead story --}}
            @if($lead)
                <article class="hx-lead">
                    @if($lead->featured_image || $lead->thumbnail)
                        <img class="hx-lead-img" src="{{ $lead->featured_image ?: $lead->thumbnail }}" alt="{{ $lead->title }}" loading="eager" fetchpriority="high">
                    @else
                        <div class="hx-lead-fallback"></div>
                    @endif
                    <div class="hx-lead-shade"></div>

                    <div class="hx-lead-body">
                        @if($lead->is_breaking)
                            <span class="hx-flag hx-flag-live">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                                {{ \App\Helpers\PortalLang::t('breaking_news') }}
                            </span>
                        @else
                            <span class="hx-flag hx-flag-cat">{{ $catName($lead) }}</span>
                        @endif

                        <h2 class="hx-lead-title">
                            <a href="{{ route('news.show', $lead->slug) }}" class="hx-stretch">{{ $lead->title }}</a>
                        </h2>

                        @if($lead->short_description)
                            <p class="hx-lead-desc">{{ \Illuminate\Support\Str::limit($lead->short_description, 170) }}</p>
                        @endif

                        <div class="hx-lead-foot">
                            <div class="hx-meta">
                                @if($leadDate)
                                    <span>
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                                        {{ $leadDate }}
                                    </span>
                                    <i>|</i>
                                @endif
                                <span>
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                    {{ $ago($lead) }}
                                </span>
                            </div>
                            <a href="{{ route('news.show', $lead->slug) }}" class="hx-read">
                                <span>{{ \App\Helpers\PortalLang::t('read_more') }}</span>
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </article>
            @else
                <div class="hx-empty">{{ \App\Helpers\PortalLang::t('no_articles_found') }}</div>
            @endif

            {{-- Right-hand list --}}
            @if($listItems->isNotEmpty())
                <div class="hx-list">
                    @foreach($listItems as $item)
                        <article class="hx-row">
                            <a href="{{ route('news.show', $item->slug) }}" class="hx-thumb" tabindex="-1" aria-hidden="true">
                                @if($photo($item))
                                    <img src="{{ $photo($item) }}" alt="" loading="lazy">
                                @endif
                            </a>
                            <div class="hx-rowbody">
                                <span class="hx-chip" data-cat="{{ $catSlug($item) }}">{{ $catName($item) }}</span>
                                <h3 class="hx-rowtitle">
                                    <a href="{{ route('news.show', $item->slug) }}" class="hx-stretch">{{ $item->title }}</a>
                                </h3>
                                <span class="hx-time">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                    {{ $ago($item) }}
                                </span>
                            </div>
                            <span class="hx-go" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
                            </span>
                        </article>
                    @endforeach

                    <div class="hx-foot">
                        <a href="{{ $moreUrl }}" class="hx-more">
                            <span>{{ \App\Helpers\PortalLang::t('hero_more') }}</span>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>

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