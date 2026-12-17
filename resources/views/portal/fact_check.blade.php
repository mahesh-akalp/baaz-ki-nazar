@extends('layouts.portal')

@section('title', 'Fact Check Desk | Debunking Rumors & Verified Reports')
@section('description', 'Verified investigative fact checks, truth ratings, source verification, and disinformation analysis by Adivasi Samachar.')

@section('content')

    <!-- Header Banner -->
    <div style="background: linear-gradient(135deg, #111A17 0%, #1E2D28 100%); color: #F8FAFC; padding: 36px 30px; border-radius: var(--radius-lg); margin-bottom: 32px; box-shadow: var(--shadow-md);">
        <div style="display:inline-flex; align-items:center; gap:8px; background:rgba(99, 102, 241, 0.25); color:var(--blue-accent); font-size:11px; font-weight:800; padding:4px 10px; border-radius:4px; text-transform:uppercase; margin-bottom:8px;">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="m9 12 2 2 4-4"></path></svg>
            Independent Fact-Check Desk
        </div>
        <h1 style="font-family:'Playfair Display', Georgia, serif; font-size:clamp(26px, 3.5vw, 38px); font-weight:900; margin:4px 0 8px;">
            Fact Checks & Disinformation Verification
        </h1>
        <p style="color:var(--text-muted); font-size:14px; max-width:650px;">
            Our editorial desk rigorously monitors claims circulating on social media, public speeches, and broadcasts to separate truth from misleading narratives.
        </p>
    </div>

    <!-- Fact Check Cards Grid -->
    <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(320px, 1fr)); gap:24px;">
        @forelse($factChecks as $item)
            @php
                $verdict = strtolower($item->fact_verdict ?: 'misleading');
                $badgeBg = '#ef4444';
                $badgeText = 'FALSE';
                if ($verdict === 'true') {
                    $badgeBg = '#10b981';
                    $badgeText = 'VERIFIED TRUE';
                } elseif ($verdict === 'partly_true') {
                    $badgeBg = '#f59e0b';
                    $badgeText = 'PARTLY TRUE';
                } elseif ($verdict === 'misleading') {
                    $badgeBg = '#ea580c';
                    $badgeText = 'MISLEADING';
                }
            @endphp
            <article style="background:var(--card-bg); border:1px solid var(--border-color); border-radius:var(--radius-md); overflow:hidden; display:flex; flex-direction:column; box-shadow:var(--shadow-sm); transition:transform 0.2s ease, box-shadow 0.2s ease;">
                
                <!-- Image & Verdict Overlay Badge -->
                <div style="position:relative; aspect-ratio:16/9; background:#e2e8f0; overflow:hidden;">
                    <img src="{{ $item->thumbnail ?: $item->featured_image ?: 'https://images.unsplash.com/photo-1585829365295-ab7cd400c167?w=600&auto=format&fit=crop&q=80' }}" alt="{{ $item->title }}" style="width:100%; height:100%; object-fit:cover;">
                    <div style="position:absolute; bottom:12px; left:12px; background:{{ $badgeBg }}; color:#F8FAFC; font-size:11px; font-weight:800; letter-spacing:0.5px; padding:4px 10px; border-radius:4px; box-shadow:0 2px 6px rgba(0,0,0,0.3);">
                        {{ $badgeText }}
                    </div>
                </div>

                <div style="padding:20px; flex:1; display:flex; flex-direction:column;">
                    <div class="kicker" style="margin-bottom:6px;">
                        <span>{{ $item->category?->name ?? 'Fact Check' }}</span>
                        <span class="kicker-time">• {{ $item->publish_date?->format('M d, Y') }}</span>
                    </div>

                    <h3 style="font-size:16.5px; font-weight:700; line-height:1.35; margin:6px 0 10px;">
                        <a href="{{ route('news.show', $item->slug) }}" style="color:var(--text-main);">{{ $item->title }}</a>
                    </h3>

                    @if($item->fact_claim)
                        <div style="background:var(--page-bg); border-left:3px solid {{ $badgeBg }}; padding:10px 12px; border-radius:0 4px 4px 0; margin-bottom:12px; font-size:12.5px; color:var(--text-muted);">
                            <strong>Claim:</strong> "{{ \Illuminate\Support\Str::limit($item->fact_claim, 120) }}"
                        </div>
                    @endif

                    <p style="font-size:13px; color:var(--text-muted); line-height:1.55; margin-top:auto;">
                        {{ \Illuminate\Support\Str::limit($item->short_description, 100) }}
                    </p>

                    <div style="margin-top:16px; padding-top:12px; border-top:1px solid var(--border-color); display:flex; justify-content:space-between; align-items:center; font-size:12px; color:var(--brand-color); font-weight:700;">
                        <span>Read Full Investigation</span>
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </div>
                </div>
            </article>
        @empty
            <div style="grid-column:1/-1; background:var(--card-bg); border:1px solid var(--border-color); padding:40px; text-align:center; border-radius:var(--radius-md); color:var(--text-muted);">
                No fact check reports published yet. All verified investigations will be archived here.
            </div>
        @endforelse
    </div>

    <div style="margin-top:36px;">
        {{ $factChecks->links() }}
    </div>

@endsection
