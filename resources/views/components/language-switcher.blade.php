<div class="lang-selector-dropdown">
    @php
        $curr = app()->getLocale();
        $label = match($curr) {
            'hi' => 'हिन्दी',
            'gu' => 'ગુજરાતી',
            default => 'English'
        };
    @endphp

    <button type="button" class="lang-toggle-btn" aria-label="Select Language">
        🌐 <span>{{ $label }}</span> ▼
    </button>

    <div class="lang-menu">
        <a href="{{ request()->fullUrlWithQuery(['lang' => 'hi']) }}" class="{{ $curr === 'hi' ? 'active' : '' }}">
            हिन्दी (Hindi)
        </a>
        <a href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}" class="{{ $curr === 'en' ? 'active' : '' }}">
            English
        </a>
        <a href="{{ request()->fullUrlWithQuery(['lang' => 'gu']) }}" class="{{ $curr === 'gu' ? 'active' : '' }}">
            ગુજરાતી (Gujarati)
        </a>
    </div>
</div>
