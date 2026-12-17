@php
    $links = collect($socialLinks ?? []);
@endphp
@if($links->isNotEmpty())
    <div class="social-links-row {{ $class ?? '' }}" aria-label="{{ \App\Helpers\PortalLang::t('official_social_links', null, 'Official Social Media Links') }}">
        @foreach($links as $link)
            @if(!empty($link->url))
                <a href="{{ $link->url }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="social-icon-btn social-icon-{{ $link->platform ?? 'other' }}"
                   title="{{ $link->name }}"
                   aria-label="{{ \App\Helpers\PortalLang::t('follow_us_on', null, 'Follow us on') }} {{ $link->name }}">
                    {!! $link->svg_icon !!}
                </a>
            @endif
        @endforeach
    </div>
@endif
