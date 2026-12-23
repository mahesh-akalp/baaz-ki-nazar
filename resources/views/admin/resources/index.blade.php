@extends('admin.layouts.app')

@section('title', $definition['label'])

@section('content')
    <header class="admin-top"><h1>{{ $definition['label'] }}</h1><span>{{ $items->total() }} records</span></header>
    <link rel="stylesheet" href="{{ asset('css/admin-resources.css') }}">

    @if($resource !== 'comments')
        <details class="panel" open>
            <summary style="font-weight:700;cursor:pointer">Add {{ strtolower($definition['label']) }} item</summary>
            <form method="post" action="{{ route('admin.resources.store', $resource) }}" enctype="multipart/form-data" class="form-grid" style="margin-top:18px">
                @csrf
                @foreach($fields as $field)
                    @if($field['name'] === 'is_featured')
                        <div class="article-options">
                    @endif
                    @php
                        $default = match($field['name']) {
                            'publish_date' => now()->format('Y-m-d\TH:i'),
                            'language' => 'en',
                            default => ($field['type'] === 'checkbox' ? false : '')
                        };
                        $value = old($field['name'], $default);
                    @endphp
                    @if($field['type'] === 'image')
                        <div class="field wide image-widget" data-field="{{ $field['name'] }}">
                            <span class="field-label">{{ $field['label'] }}</span>
                            <div class="image-mode-tabs">
                                <button type="button" class="btn-img-tab active" data-tab="file">📁 Upload Photo</button>
                                <button type="button" class="btn-img-tab" data-tab="url">🔗 Image URL</button>
                            </div>
                            <div class="tab-pane-file">
                                <input type="file" name="{{ $field['name'] }}_file" accept="image/jpeg,image/png,image/webp,image/gif" class="img-file-input">
                            </div>
                            <div class="tab-pane-url" style="display:none;">
                                <input type="text" name="{{ $field['name'] }}" value="{{ $value }}" class="img-url-input" placeholder="https://example.com/image.jpg">
                            </div>
                            <div class="img-preview-box" style="display:none;">
                                <img src="" alt="Preview" class="img-preview-tag">
                                <div class="img-preview-info">
                                    <span class="img-preview-text"></span>
                                </div>
                            </div>
                        </div>
                    @else
                        <label class="field {{ in_array($field['type'], ['textarea']) ? 'wide' : '' }} {{ $field['type'] === 'checkbox' ? 'check' : '' }}">
                            @if($field['type'] === 'checkbox')
                                <input type="checkbox" name="{{ $field['name'] }}" value="1" @checked($value)>
                                <span>{{ $field['label'] }}</span>
                            @elseif($field['type'] === 'select')
                                <span>{{ $field['label'] }}</span><select name="{{ $field['name'] }}" @required($field['required'] ?? false)><option value="">Choose…</option>@foreach($field['options'] as $option=>$label)<option value="{{ $option }}" @selected((string)$value === (string)$option)>{{ $label }}</option>@endforeach</select>
                            @elseif($field['type'] === 'textarea')
                                <span>{{ $field['label'] }}</span><textarea name="{{ $field['name'] }}" @required($field['required'] ?? false) @if(!empty($field['max'])) maxlength="{{ $field['max'] }}" @endif>{{ $value }}</textarea>
                            @elseif($field['type'] === 'taxonomy')
                                @include('admin.resources._taxonomy', ['selectedCats' => old('category_ids', []), 'selectedSubs' => old('sub_category_ids', [])])
                            @else
                                <span>{{ $field['label'] }}</span><input type="{{ $field['type'] }}" name="{{ $field['name'] }}" value="{{ $value }}" @required($field['required'] ?? false) @if(!empty($field['max'])) maxlength="{{ $field['max'] }}" @endif>
                            @endif
                        </label>
                    @endif
                    @if($field['name'] === 'is_exclusive')
                        </div>
                    @endif  
                @endforeach
                @if($resource === 'users')<p class="muted field wide">Use a unique email and a password with at least 14 characters.</p>@endif
                <div class="field wide"><button class="admin-button">Create</button></div>
            </form>
        </details>
    @endif

    <section class="panel data-table-wrap">
        <table class="data-table">
            <thead><tr>@foreach($definition['columns'] as $column)<th>{{ str_replace('_', ' ', ucfirst($column)) }}</th>@endforeach<th>Actions</th></tr></thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        @foreach($definition['columns'] as $column)
                            @php
                                $cell = data_get($item, $column);

                                if ($column === 'category_id') {
                                    $cell = $item->category?->name ?? '-';
                                }
                                if ($column === 'status' && $item instanceof \App\Models\News && $item->isScheduledAndLive()) {
                                    $cell = 'scheduled (live now)';
                                }
                            @endphp
                            <td>@if(is_bool($cell)){{ $cell ? 'Yes' : 'No' }}@elseif(is_array($cell)){{ \Illuminate\Support\Str::limit(json_encode($cell), 120) }}@else{{ \Illuminate\Support\Str::limit((string)$cell, 180) }}@endif</td>
                        @endforeach
                        <td><div class="inline-actions">
                            @php
                                $isNews = $item instanceof \App\Models\News;
                                $canChange = !$isNews || \App\Support\AdminAccess::canChangeNews(auth()->user(), $item);
                                $canDelete = !$isNews || \App\Support\AdminAccess::canDeleteNews(auth()->user());
                            @endphp
                            @if($canChange)
                            <details><summary class="admin-button light" style="cursor:pointer">Edit</summary>
                                <form method="post" action="{{ route('admin.resources.update', [$resource, $item->id]) }}" enctype="multipart/form-data" class="form-grid panel" style="min-width:min(620px,75vw)">
                                    @csrf @method('PUT')
                                    @foreach($fields as $field)
                                        @if($field['name'] === 'is_featured')
                                            <div class="article-options">
                                        @endif
                                        @php($value = old($field['name'], $field['type'] === 'checkbox' ? (bool)data_get($item, $field['name']) : data_get($item, $field['name'], '')))
                                        @if($resource === 'users' && $field['name'] === 'role_id')@php($value = old('role_id', $item->roles->first()?->id))@endif
                                        @if($field['type'] === 'image')
                                            <div class="field wide image-widget" data-field="{{ $field['name'] }}">
                                                <span class="field-label">{{ $field['label'] }}</span>
                                                <div class="image-mode-tabs">
                                                    <button type="button" class="btn-img-tab active" data-tab="file">📁 Upload Photo</button>
                                                    <button type="button" class="btn-img-tab" data-tab="url">🔗 Image URL</button>
                                                </div>
                                                <div class="tab-pane-file">
                                                    <input type="file" name="{{ $field['name'] }}_file" accept="image/jpeg,image/png,image/webp,image/gif" class="img-file-input">
                                                </div>
                                                <div class="tab-pane-url" style="display:none;">
                                                    <input type="text" name="{{ $field['name'] }}" value="{{ $value }}" class="img-url-input" placeholder="https://example.com/image.jpg">
                                                </div>
                                                <div class="img-preview-box" style="{{ $value ? '' : 'display:none;' }}">
                                                    <img src="{{ $value ?: '' }}" alt="Preview" class="img-preview-tag">
                                                    <div class="img-preview-info">
                                                        <span class="img-preview-text">{{ $value ? \Illuminate\Support\Str::limit((string)$value, 60) : '' }}</span>
                                                    </div>
                                                </div>
                                                @if($value)
                                                    <label class="remove-img-label" style="display:inline-flex;align-items:center;gap:6px;margin-top:8px;font-size:12px;color:#a5272d;cursor:pointer;">
                                                        <input type="checkbox" name="remove_{{ $field['name'] }}" value="1">
                                                        <span>Remove current image</span>
                                                    </label>
                                                @endif
                                            </div>
                                        @else
                                            <label class="field {{ in_array($field['type'], ['textarea']) ? 'wide' : '' }} {{ $field['type'] === 'checkbox' ? 'check' : '' }}">
                                                @if($field['type'] === 'checkbox')<input type="checkbox" name="{{ $field['name'] }}" value="1" @checked($value)><span>{{ $field['label'] }}</span>
                                                @elseif($field['type'] === 'select')<span>{{ $field['label'] }}</span><select name="{{ $field['name'] }}" @required($field['required'] ?? false)><option value="">Choose…</option>@foreach($field['options'] as $option=>$label)<option value="{{ $option }}" @selected((string)$value === (string)$option)>{{ $label }}</option>@endforeach</select>
                                                @elseif($field['type'] === 'textarea')<span>{{ $field['label'] }}</span><textarea name="{{ $field['name'] }}" @required($field['required'] ?? false) @if(!empty($field['max'])) maxlength="{{ $field['max'] }}" @endif>@if(is_array($value)){{ json_encode($value, JSON_PRETTY_PRINT) }}@else{{ $value }}@endif</textarea>
                                                @elseif($field['type'] === 'taxonomy')
                                                    @include('admin.resources._taxonomy', ['selectedCats' => $item->categories->pluck('id')->all(), 'selectedSubs' => $item->subCategories->pluck('id')->all()])
                                                @else<span>{{ $field['label'] }}</span><input type="{{ $field['type'] }}" name="{{ $field['name'] }}" value="{{ $field['type'] === 'datetime-local' && $value ? \Illuminate\Support\Carbon::parse($value)->format('Y-m-d\TH:i') : $value }}" @required($field['required'] ?? false) @if(!empty($field['max'])) maxlength="{{ $field['max'] }}" @endif>
                                                @endif
                                            </label>
                                        @endif
                                        @if($field['name'] === 'is_exclusive')
                                            </div>
                                        @endif
                                    @endforeach
                                    <div class="field wide"><button class="admin-button">Save changes</button></div>
                                </form>
                            </details>
                            @else
                                <span class="muted">Only an editor can change this</span>
                            @endif
                            @if($canDelete)
                            <form method="post" action="{{ route('admin.resources.destroy', [$resource, $item->id]) }}" onsubmit="return confirm('Delete this item?')">@csrf @method('DELETE')<button class="admin-button danger">Delete</button></form>
                            @endif
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="{{ count($definition['columns']) + 1 }}" class="muted">No records yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $items->links() }}</div>
    </section>

    <style>
        .tax-chips{display:flex;flex-wrap:wrap;gap:8px;margin:6px 0 10px}
        .tax-chip{display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border:1px solid #c5d0d5;border-radius:999px;background:#fff;font-size:13px;font-weight:600;cursor:pointer}
        .tax-chip input{margin:0}
        .tax-chip:has(input:checked){background:#e10600;border-color:#e10600;color:#fff}
        .tax-sub-group{margin-top:4px;padding:10px 12px;background:#f7f9fa;border:1px dashed #c5d0d5;border-radius:6px}
    </style>

    <script>
    document.addEventListener('DOMContentLoaded', function () {

        document.querySelectorAll('.taxonomy-widget').forEach(function (w) {
            const form = w.closest('form');
            const primary = form ? form.querySelector('select[name="category_id"]') : null;

            function sync() {
                const p = primary ? primary.value : '';
                // the primary category is always included, so hide its checkbox
                w.querySelectorAll('.tax-cats .tax-chip').forEach(function (chip) {
                    const isPrimary = chip.dataset.cat === p;
                    chip.style.display = isPrimary ? 'none' : '';
                    if (isPrimary) chip.querySelector('input').checked = false;
                });
                // show the divisions only for the primary + ticked categories
                const active = new Set();
                if (p) active.add(p);
                w.querySelectorAll('.tax-cats input:checked').forEach(function (cb) { active.add(cb.value); });
                w.querySelectorAll('.tax-sub-group').forEach(function (g) {
                    const on = active.has(g.dataset.cat);
                    g.style.display = on ? '' : 'none';
                    g.querySelectorAll('input').forEach(function (i) { i.disabled = !on; if (!on) i.checked = false; });
                });
            }

            if (primary) primary.addEventListener('change', sync);
            w.addEventListener('change', sync);
            sync();
        });

        function initImageWidgets() {
            document.querySelectorAll('.image-widget').forEach(function (widget) {
                if (widget.dataset.initialized) return;
                widget.dataset.initialized = 'true';

                const tabBtns = widget.querySelectorAll('.btn-img-tab');
                const filePane = widget.querySelector('.tab-pane-file');
                const urlPane = widget.querySelector('.tab-pane-url');
                const fileInput = widget.querySelector('.img-file-input');
                const urlInput = widget.querySelector('.img-url-input');
                const previewBox = widget.querySelector('.img-preview-box');
                const previewImg = widget.querySelector('.img-preview-tag');
                const previewText = widget.querySelector('.img-preview-text');

                tabBtns.forEach(function (btn) {
                    btn.addEventListener('click', function (e) {
                        e.preventDefault();
                        tabBtns.forEach(b => b.classList.remove('active'));
                        btn.classList.add('active');
                        const tab = btn.dataset.tab;
                        if (tab === 'file') {
                            filePane.style.display = 'block';
                            urlPane.style.display = 'none';
                        } else {
                            filePane.style.display = 'none';
                            urlPane.style.display = 'block';
                        }
                    });
                });

                if (fileInput) {
                    fileInput.addEventListener('change', function () {
                        if (fileInput.files && fileInput.files[0]) {
                            const file = fileInput.files[0];
                            const reader = new FileReader();
                            reader.onload = function (e) {
                                previewImg.src = e.target.result;
                                previewText.textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
                                previewBox.style.display = 'flex';
                            };
                            reader.readAsDataURL(file);
                        }
                    });
                }

                if (urlInput) {
                    urlInput.addEventListener('input', function () {
                        const url = urlInput.value.trim();
                        if (url) {
                            previewImg.src = url;
                            previewText.textContent = url;
                            previewBox.style.display = 'flex';
                        } else if (!fileInput || !fileInput.files || !fileInput.files[0]) {
                            previewBox.style.display = 'none';
                        }
                    });
                }
            });
        }

        initImageWidgets();
        document.querySelectorAll('details').forEach(d => d.addEventListener('toggle', initImageWidgets));
    });
    </script>

    <style>
        .rte{grid-column:1/-1;border:1px solid #c5d0d5;border-radius:10px;background:#fff;overflow:hidden;transition:border-color .15s,box-shadow .15s}
        .rte:focus-within{border-color:#e10600;box-shadow:0 0 0 3px rgba(225,6,0,.14)}
        .rte-bar{display:flex;flex-wrap:wrap;align-items:center;gap:2px;padding:6px 8px;background:linear-gradient(#fff,#f5f7f8);border-bottom:1px solid #dce3e7}
        .rte-sep{width:1px;height:20px;background:#dce3e7;margin:0 6px}
        .rte-btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;min-width:34px;height:34px;padding:0 8px;border:0;border-radius:8px;background:transparent;color:#33444f;font:700 12.5px Arial,sans-serif;cursor:pointer;transition:background .12s,color .12s}
        .rte-btn:hover{background:#e9eef1}
        .rte-btn:focus-visible{outline:2px solid #e10600;outline-offset:1px}
        .rte-btn.on{background:#fde8e7;color:#e10600}
        .rte-btn.accent{background:#e10600;color:#fff;padding:0 13px}
        .rte-btn.accent:hover{background:#b80500}
        .rte-area{position:relative;min-height:380px;max-height:70vh;overflow:auto;padding:18px 22px;font:17px/1.75 Georgia,'Times New Roman',serif;color:#1c2a33;outline:none}
        .rte-area.is-empty:before{content:attr(data-placeholder);position:absolute;top:18px;left:22px;color:#8a99a3;pointer-events:none}
        .rte-area p{margin:0 0 1em}
        .rte-area h2{font-size:1.45em;line-height:1.3;margin:1.2em 0 .5em}
        .rte-area h3{font-size:1.2em;line-height:1.3;margin:1.1em 0 .5em}
        .rte-area ul,.rte-area ol{margin:0 0 1em;padding-left:1.5em}
        .rte-area blockquote{margin:1em 0;padding:8px 16px;border-left:4px solid #e10600;background:#f7f9fa;font-style:italic}
        .rte-area a{color:#e10600;text-decoration:underline}
        .rte-area img{display:block;max-width:100%;height:auto;margin:12px 0;border-radius:8px}
        .rte-foot{display:flex;flex-wrap:wrap;justify-content:space-between;gap:6px 16px;padding:7px 14px;border-top:1px solid #e8edf0;background:#fafbfc;font:12px Arial,sans-serif;color:#5e707b}
        .rte-msg.err{color:#a5272d;font-weight:700}

        /* embed cards inside the editor */
        .rte-area figure.embed{position:relative;margin:14px 0;padding:14px 46px 14px 16px;border:1px dashed #b9c6cd;border-radius:12px;background:#f7f9fa;font-family:Arial,sans-serif;user-select:none}
        .rte-area figure.embed:before{display:block;font:800 11px Arial,sans-serif;letter-spacing:.7px;text-transform:uppercase;color:#e10600}
        .rte-area figure.embed:after{content:attr(data-url);display:block;margin-top:4px;font:13px/1.4 Arial,sans-serif;color:#33444f;word-break:break-all}
        .rte-area figure.embed[data-embed="youtube"]:before{content:"▶  YouTube video"}
        .rte-area figure.embed[data-embed="twitter"]:before{content:"𝕏  Post from X (Twitter)"}
        .rte-area figure.embed[data-embed="facebook"]:before{content:"f  Facebook video or post"}
        .rte-area figure.embed[data-embed="instagram"]:before{content:"◎  Instagram post or reel"}
        .rte-embed-x{position:absolute;top:8px;right:8px;width:28px;height:28px;border:0;border-radius:50%;background:#e4eaed;color:#33444f;font:700 18px/1 Arial,sans-serif;cursor:pointer}
        .rte-embed-x:hover{background:#e10600;color:#fff}

        /* dialog (replaces the browser pop-ups) */
        .rte-dialog{border:0;border-radius:16px;padding:0;width:min(520px,92vw);color:#1c2a33;box-shadow:0 28px 70px rgba(0,0,0,.4)}
        .rte-dialog::backdrop{background:rgba(15,20,24,.55)}
        .rte-dlg-form header{display:flex;align-items:center;justify-content:space-between;padding:14px 20px;border-bottom:1px solid #e8edf0}
        .rte-dlg-form h3{margin:0;font:800 17px Arial,sans-serif}
        .rte-dlg-x{width:34px;height:34px;border:0;border-radius:8px;background:transparent;color:#5e707b;font-size:26px;line-height:1;cursor:pointer}
        .rte-dlg-x:hover{background:#eef2f4}
        .rte-dlg-body{display:grid;gap:14px;padding:18px 20px}
        .rte-dlg-intro{margin:0;font:13.5px/1.55 Arial,sans-serif;color:#4a5b66}
        .rte-dlg-preview{max-width:100%;max-height:200px;object-fit:contain;justify-self:center;border-radius:10px;background:#f2f5f6}
        .rte-dlg-field{display:grid;gap:6px}
        .rte-dlg-field span{font:700 12.5px Arial,sans-serif;color:#243541}
        .rte-dlg-field input{width:100%;padding:11px 12px;border:1px solid #c5d0d5;border-radius:8px;font:15px Arial,sans-serif}
        .rte-dlg-field input:focus{outline:none;border-color:#e10600;box-shadow:0 0 0 3px rgba(225,6,0,.14)}
        .rte-dlg-hint{margin:0;min-height:18px;font:700 13px Arial,sans-serif}
        .rte-dlg-hint.ok{color:#1b7f46}
        .rte-dlg-hint.bad{color:#a5272d}
        .rte-dlg-form footer{display:flex;justify-content:flex-end;gap:10px;padding:14px 20px;border-top:1px solid #e8edf0;background:#f7f9fa}
        .rte-b2{padding:10px 18px;border:1px solid #c5d0d5;border-radius:8px;background:#fff;color:#243541;font:700 14px Arial,sans-serif;cursor:pointer}
        .rte-b2:hover{background:#eef2f4}
        .rte-b2.primary{background:#e10600;border-color:#e10600;color:#fff}
        .rte-b2.primary:hover{background:#b80500}
    </style>

    <script>
    (function () {
        const UPLOAD_URL = @json(\Illuminate\Support\Facades\Route::has('admin.editor-image') ? route('admin.editor-image') : '');
        try { document.execCommand('defaultParagraphSeparator', false, 'p'); } catch (e) {}

        const esc = s => String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        const BLOCKS = /<\/?(p|div|br|ul|ol|li|h[1-6]|blockquote|table|figure)\b/i;
        const svg = inner => '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + inner + '</svg>';

        /* ---------- link recognition (the server checks again when saving) ---------- */
        function detectEmbed(raw) {
            let u = (raw || '').trim();
            if (!u || /[\s"'<>]/.test(u)) return null;
            if (!/^https?:\/\//i.test(u)) u = 'https://' + u;
            let p;
            try { p = new URL(u); } catch (e) { return null; }
            const host = p.hostname.toLowerCase().replace(/^(www|m|mobile|web)\./, '');
            const path = p.pathname;
            const q = p.searchParams;
            let m;

            const yt = function (id, t) {
                const s = (t || '').match(/^(\d{1,5})s?$/);
                return { provider: 'youtube', url: 'https://www.youtube.com/watch?v=' + id + (s ? '&t=' + s[1] : '') };
            };
            if (host === 'youtu.be' && (m = path.match(/^\/([\w-]{11})(?:\/|$)/))) return yt(m[1], q.get('t'));
            if (host === 'youtube.com' || host === 'youtube-nocookie.com') {
                if (path === '/watch' && /^[\w-]{11}$/.test(q.get('v') || '')) return yt(q.get('v'), q.get('t'));
                if ((m = path.match(/^\/(?:shorts|embed|live|v)\/([\w-]{11})(?:\/|$)/))) return yt(m[1], q.get('t'));
            }
            if ((host === 'twitter.com' || host === 'x.com') &&
                (m = path.match(/^\/([A-Za-z0-9_]{1,15})\/status(?:es)?\/(\d{5,25})(?:\/|$)/))) {
                return { provider: 'twitter', url: 'https://twitter.com/' + m[1] + '/status/' + m[2] };
            }
            if (host === 'instagram.com' &&
                (m = path.match(/^\/(?:[A-Za-z0-9._]+\/)?(p|reels?|tv)\/([A-Za-z0-9_-]{5,30})(?:\/|$)/))) {
                return { provider: 'instagram', url: 'https://www.instagram.com/' + (m[1] === 'reels' ? 'reel' : m[1]) + '/' + m[2] + '/' };
            }
            const fb = (url, kind) => ({ provider: 'facebook', kind: kind, url: url });
            if (host === 'fb.watch' && (m = path.match(/^\/([A-Za-z0-9_-]{4,40})\/?$/))) return fb('https://fb.watch/' + m[1] + '/', 'video');
            if (host === 'facebook.com') {
                const v = q.get('v') || '';
                if ((path === '/watch' || path === '/watch/' || path === '/video.php') && /^\d{5,25}$/.test(v)) return fb('https://www.facebook.com/watch/?v=' + v, 'video');
                if ((m = path.match(/^\/reel\/(\d{5,25})/))) return fb('https://www.facebook.com/reel/' + m[1], 'video');
                if ((m = path.match(/^\/([A-Za-z0-9.\-]+)\/videos\/(?:[^/]+\/)?(\d{5,25})/))) return fb('https://www.facebook.com/' + m[1] + '/videos/' + m[2] + '/', 'video');
                if ((m = path.match(/^\/([A-Za-z0-9.\-]+)\/posts\/([A-Za-z0-9_-]+)/))) return fb('https://www.facebook.com/' + m[1] + '/posts/' + m[2], 'post');
                if ((m = path.match(/^\/share\/([vrp])\/([A-Za-z0-9_-]+)/))) return fb('https://www.facebook.com/share/' + m[1] + '/' + m[2] + '/', m[1] === 'p' ? 'post' : 'video');
            }
            return null;
        }
        function labelOf(e) {
            if (e.provider === 'youtube') return 'YouTube video';
            if (e.provider === 'twitter') return 'X (Twitter) post';
            if (e.provider === 'instagram') return 'Instagram post or reel';
            return e.kind === 'post' ? 'Facebook post' : 'Facebook video';
        }

        function normalizeUrl(raw) {
            const u = (raw || '').trim();
            if (!u) return '';
            return /^(https?:\/\/|mailto:|tel:|\/|#)/i.test(u) ? u : 'https://' + u;
        }
        function isGoodUrl(u) {
            if (/^(mailto:|tel:)\S+$/i.test(u) || /^\/[^\s]*$/.test(u) || /^#\S+$/.test(u)) return true;
            try { const p = new URL(u); return /^https?:$/.test(p.protocol) && p.hostname.indexOf('.') > -1; } catch (e) { return false; }
        }

        /* ---------- dialog (replaces prompt / alert) ---------- */
        function askDialog(o) {
            return new Promise(function (resolve) {
                const dlg = document.createElement('dialog');
                dlg.className = 'rte-dialog';
                const fields = (o.fields || []).map(function (f) {
                    return '<label class="rte-dlg-field"><span>' + esc(f.label) + '</span>' +
                        '<input type="text" name="' + esc(f.name) + '" value="' + esc(f.value || '') + '" placeholder="' + esc(f.placeholder || '') + '" autocomplete="off" spellcheck="false"></label>';
                }).join('');
                dlg.innerHTML =
                    '<form class="rte-dlg-form" novalidate>' +
                        '<header><h3>' + esc(o.title) + '</h3><button type="button" class="rte-dlg-x" aria-label="Close">×</button></header>' +
                        '<div class="rte-dlg-body">' +
                            (o.preview ? '<img class="rte-dlg-preview" src="' + esc(o.preview) + '" alt="">' : '') +
                            (o.intro ? '<p class="rte-dlg-intro">' + o.intro + '</p>' : '') +
                            fields +
                            '<p class="rte-dlg-hint" aria-live="polite"></p>' +
                        '</div>' +
                        '<footer><button type="button" class="rte-b2" data-act="cancel">' + esc(o.cancelText || 'Cancel') + '</button>' +
                        '<button type="submit" class="rte-b2 primary">' + esc(o.confirm || 'OK') + '</button></footer>' +
                    '</form>';
                document.body.appendChild(dlg);

                const form = dlg.querySelector('form');
                const hint = dlg.querySelector('.rte-dlg-hint');
                const inputs = Array.prototype.slice.call(dlg.querySelectorAll('input'));
                const values = function () { const v = {}; inputs.forEach(function (i) { v[i.name] = i.value.trim(); }); return v; };
                const setHint = function (text, kind) { hint.textContent = text || ''; hint.className = 'rte-dlg-hint' + (kind ? ' ' + kind : ''); };
                let finished = false;
                const finish = function (result) {
                    if (finished) return;
                    finished = true;
                    if (dlg.open) dlg.close();
                    dlg.remove();
                    resolve(result);
                };

                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const v = values();
                    const err = o.validate ? o.validate(v) : '';
                    if (err) { setHint(err, 'bad'); return; }
                    finish(v);
                });
                dlg.querySelector('[data-act="cancel"]').addEventListener('click', function () { finish(null); });
                dlg.querySelector('.rte-dlg-x').addEventListener('click', function () { finish(null); });
                dlg.addEventListener('cancel', function (e) { e.preventDefault(); finish(null); });
                dlg.addEventListener('click', function (e) { if (e.target === dlg) finish(null); });
                if (o.live) {
                    inputs.forEach(function (i) {
                        i.addEventListener('input', function () {
                            const r = o.live(values());
                            setHint(r ? r.text : '', r ? (r.ok ? 'ok' : 'bad') : '');
                        });
                    });
                }
                dlg.showModal();
                if (inputs[0]) { inputs[0].focus(); inputs[0].select(); }
            });
        }

        function initialHtml(raw) {
            raw = (raw || '').trim();
            if (!raw) return '<p><br></p>';
            if (BLOCKS.test(raw)) return scrub(raw);
            return raw.split(/\r?\n+/).map(function (s) { return s.trim(); }).filter(Boolean).map(function (s) { return '<p>' + esc(s) + '</p>'; }).join('');
        }
        function scrub(html) {
            const doc = new DOMParser().parseFromString('<body>' + html + '</body>', 'text/html');
            doc.querySelectorAll('script,style,iframe,object,embed,form,link,meta,svg,math,noscript').forEach(function (n) { n.remove(); });
            doc.body.querySelectorAll('*').forEach(function (el) {
                Array.prototype.slice.call(el.attributes).forEach(function (a) {
                    const n = a.name.toLowerCase();
                    if (n.indexOf('on') === 0 || ((n === 'href' || n === 'src') && /^\s*(javascript|data|vbscript):/i.test(a.value))) {
                        el.removeAttribute(a.name);
                    }
                });
            });
            return doc.body.innerHTML;
        }

        const GROUPS = [
            [['undo', 'Undo (Ctrl+Z)', svg('<path d="M3 7v6h6"/><path d="M21 17a9 9 0 0 0-15-6.7L3 13"/>')],
            ['redo', 'Redo (Ctrl+Y)', svg('<path d="M21 7v6h-6"/><path d="M3 17a9 9 0 0 1 15-6.7L21 13"/>')]],
            [['bold', 'Bold (Ctrl+B)', svg('<path d="M6 4h8a4 4 0 0 1 0 8H6z"/><path d="M6 12h9a4 4 0 0 1 0 8H6z"/>')],
            ['italic', 'Italic (Ctrl+I)', svg('<line x1="19" y1="4" x2="10" y2="4"/><line x1="14" y1="20" x2="5" y2="20"/><line x1="15" y1="4" x2="9" y2="20"/>')]],
            [['h2', 'Large heading', '<b>H2</b>'],
            ['h3', 'Small heading', '<b>H3</b>'],
            ['ul', 'Bullet list', svg('<line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><circle cx="3.5" cy="6" r="1"/><circle cx="3.5" cy="12" r="1"/><circle cx="3.5" cy="18" r="1"/>')],
            ['ol', 'Numbered list', '<b>1.</b>'],
            ['quote', 'Quote', '<b>“ ”</b>']],
            [['link', 'Add or edit a link (Ctrl+K)', svg('<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>')],
            ['unlink', 'Remove link', svg('<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/><line x1="4" y1="4" x2="20" y2="20"/>')]],
            [['image', 'Upload a picture', svg('<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/>')],
            ['imageurl', 'Picture from a web address', svg('<circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15 15 0 0 1 0 20 15 15 0 0 1 0-20"/>')]],
            [['video', 'Embed a video or post: YouTube, X, Facebook, Instagram', svg('<rect x="2" y="5" width="14" height="14" rx="2"/><path d="m22 8-6 4 6 4z"/>') + '<span>Video</span>', 'accent']],
            [['clear', 'Clear formatting', '<b>Tx</b>']]
        ];

        function enhance(ta) {
            if (ta.dataset.rte) return;
            ta.dataset.rte = '1';

            const label = ta.closest('label') || ta.parentNode;
            const form = ta.closest('form');
            const wasRequired = ta.required;
            ta.required = false;
            ta.style.display = 'none';

            const barHtml = GROUPS.map(function (g) {
                return g.map(function (b) {
                    return '<button type="button" class="rte-btn' + (b[3] ? ' ' + b[3] : '') + '" data-cmd="' + b[0] + '" title="' + esc(b[1]) + '" aria-label="' + esc(b[1]) + '">' + b[2] + '</button>';
                }).join('');
            }).join('<span class="rte-sep"></span>');

            const wrap = document.createElement('div');
            wrap.className = 'rte';
            wrap.innerHTML =
                '<div class="rte-bar" role="toolbar" aria-label="Text formatting">' + barHtml + '</div>' +
                '<div class="rte-area" contenteditable="true" spellcheck="true" data-placeholder="Write the story here. Press Enter for a new paragraph."></div>' +
                '<div class="rte-foot"><span><span class="rte-count"></span> &nbsp;·&nbsp; Enter = new paragraph, Shift+Enter = line break</span><span class="rte-msg"></span></div>' +
                '<input type="file" accept="image/jpeg,image/png,image/webp,image/gif" hidden>';
            label.after(wrap);

            const bar = wrap.querySelector('.rte-bar');
            const area = wrap.querySelector('.rte-area');
            const count = wrap.querySelector('.rte-count');
            const msgEl = wrap.querySelector('.rte-msg');
            const fileInput = wrap.querySelector('input[type=file]');

            const msg = function (t, err) { msgEl.textContent = t || ''; msgEl.className = 'rte-msg' + (err ? ' err' : ''); };

            /* ---- embeds inside the editor: a card with a remove button ---- */
            function decorate() {
                area.querySelectorAll('figure.embed').forEach(function (f) {
                    f.setAttribute('contenteditable', 'false');
                    if (!f.querySelector('.rte-embed-x')) {
                        const x = document.createElement('button');
                        x.type = 'button';
                        x.className = 'rte-embed-x';
                        x.setAttribute('contenteditable', 'false');
                        x.setAttribute('aria-label', 'Remove this embed');
                        x.title = 'Remove this embed';
                        x.textContent = '×';
                        f.appendChild(x);
                    }
                });
            }
            function contentClone() {
                const c = area.cloneNode(true);
                c.querySelectorAll('figure.embed').forEach(function (f) { f.textContent = ''; f.removeAttribute('contenteditable'); });
                return c;
            }
            function isEmptyNow() {
                return !contentClone().textContent.replace(/\u00a0/g, ' ').trim() && !area.querySelector('img, figure.embed');
            }
            function sync() {
                decorate();
                const empty = isEmptyNow();
                ta.value = empty ? '' : contentClone().innerHTML;
                area.classList.toggle('is-empty', empty);
                count.textContent = (contentClone().textContent.trim().match(/\S+/g) || []).length + ' words';
            }

            /* ---- keep the caret while dialogs are open ---- */
            let saved = null;
            const inArea = function (n) { return !!n && area.contains(n.nodeType === 3 ? n.parentNode : n); };
            function save() {
                const s = getSelection();
                if (s.rangeCount && inArea(s.anchorNode)) saved = s.getRangeAt(0).cloneRange();
            }
            function restore() {
                area.focus();
                if (saved) { const s = getSelection(); s.removeAllRanges(); s.addRange(saved); }
            }
            ['keyup', 'mouseup', 'focus', 'input'].forEach(function (ev) { area.addEventListener(ev, save); });
            bar.addEventListener('mousedown', function (e) { if (e.target.closest('.rte-btn')) e.preventDefault(); });

            function toggleBlock(tag) {
                const cur = (document.queryCommandValue('formatBlock') || '').toLowerCase().replace(/[<>]/g, '');
                document.execCommand('formatBlock', false, '<' + (cur === tag ? 'p' : tag) + '>');
            }

            /* ---- link ---- */
            async function addLink() {
                const node = saved ? saved.startContainer : null;
                const el = node ? (node.nodeType === 3 ? node.parentElement : node) : null;
                const anchor = el && el.closest ? el.closest('a') : null;
                const collapsed = !saved || saved.collapsed;
                const needText = collapsed && !anchor;

                const res = await askDialog({
                    title: anchor ? 'Edit link' : 'Add a link',
                    intro: needText ? 'No words are selected, so the link text is entered below. Tip: select some words first, then click Link.' : '',
                    fields: [{ name: 'url', label: 'Link address', value: anchor ? anchor.getAttribute('href') : '', placeholder: 'https://example.com/page' }]
                        .concat(needText ? [{ name: 'text', label: 'Text to show', placeholder: 'e.g. Read the full report' }] : []),
                    confirm: anchor ? 'Save link' : 'Add link',
                    validate: function (v) { const u = normalizeUrl(v.url); return u && isGoodUrl(u) ? '' : 'Please enter a valid link address.'; }
                });
                restore();
                if (!res) return;

                const url = normalizeUrl(res.url);
                if (anchor && collapsed) {
                    anchor.setAttribute('href', url);
                } else if (collapsed) {
                    document.execCommand('insertHTML', false, '<a href="' + esc(url) + '">' + esc(res.text || url.replace(/^(https?:\/\/|mailto:|tel:)/i, '')) + '</a>');
                } else {
                    document.execCommand('createLink', false, url);
                }
                area.querySelectorAll('a[href]').forEach(function (a) {
                    if (/^https?:/i.test(a.getAttribute('href'))) { a.target = '_blank'; a.rel = 'noopener noreferrer'; }
                });
            }

            /* ---- pictures ---- */
            function insertImage(url, alt) {
                restore();
                document.execCommand('insertHTML', false, '<img src="' + esc(url) + '" alt="' + esc(alt || '') + '">');
                sync();
            }
            async function addImageUrl() {
                const res = await askDialog({
                    title: 'Picture from a web address',
                    intro: 'Only use pictures you have the right to publish.',
                    fields: [
                        { name: 'url', label: 'Picture address', placeholder: 'https://example.com/photo.jpg' },
                        { name: 'alt', label: 'Short description (helps readers and Google)', placeholder: 'e.g. Flooded road in Bhopal' }
                    ],
                    confirm: 'Insert picture',
                    validate: function (v) { return /^https?:\/\/\S+$/i.test(v.url) ? '' : 'Please enter the full address, starting with https://'; }
                });
                if (res) insertImage(res.url, res.alt); else restore();
            }
            async function upload(file) {
                if (!file || file.type.indexOf('image/') !== 0) return;
                if (!UPLOAD_URL) { msg('Picture upload is not set up yet (route missing).', true); return; }
                if (file.size > 5 * 1024 * 1024) { msg('The picture is larger than 5 MB.', true); return; }
                save();
                msg('Uploading picture…');
                const fd = new FormData();
                fd.append('image', file);
                const tokenEl = form ? form.querySelector('input[name="_token"]') : null;
                fd.append('_token', tokenEl ? tokenEl.value : '');
                try {
                    const res = await fetch(UPLOAD_URL, {
                        method: 'POST', body: fd, credentials: 'same-origin',
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    const data = await res.json().catch(function () { return {}; });
                    if (!res.ok || !data.url) throw new Error(data.message || 'Upload failed');
                    msg('');
                    const ask = await askDialog({
                        title: 'Picture uploaded',
                        preview: data.url,
                        fields: [{ name: 'alt', label: 'Short description (helps readers and Google)', placeholder: 'e.g. Flooded road in Bhopal' }],
                        confirm: 'Insert picture',
                        cancelText: "Don't insert"
                    });
                    if (ask) insertImage(data.url, ask.alt); else restore();
                } catch (e) {
                    msg(e.message, true);
                }
            }

            /* ---- video / social embed ---- */
            function insertEmbed(info) {
                restore();
                document.execCommand('insertHTML', false,
                    '<figure class="embed" data-embed="' + esc(info.provider) + '" data-url="' + esc(info.url) + '" contenteditable="false"></figure><p><br></p>');
                sync();
            }
            async function addEmbed() {
                const res = await askDialog({
                    title: 'Embed a video or post',
                    intro: 'Paste the link of a <b>YouTube</b> video, an <b>X (Twitter)</b> post, a <b>Facebook</b> video or an <b>Instagram</b> post or reel.',
                    fields: [{ name: 'url', label: 'Link', placeholder: 'https://www.youtube.com/watch?v=…' }],
                    confirm: 'Embed',
                    live: function (v) {
                        if (!v.url) return null;
                        const e = detectEmbed(v.url);
                        return e ? { ok: true, text: '✓ ' + labelOf(e) + ' recognised' }
                                : { ok: false, text: 'This link is not recognised. Use the address of one video or post.' };
                    },
                    validate: function (v) { return detectEmbed(v.url) ? '' : 'This is not a supported YouTube, X, Facebook or Instagram link.'; }
                });
                if (!res) { restore(); return; }
                insertEmbed(detectEmbed(res.url));
            }

            /* ---- toolbar ---- */
            async function run(cmd) {
                save();
                switch (cmd) {
                    case 'undo': case 'redo': case 'bold': case 'italic': restore(); document.execCommand(cmd); break;
                    case 'h2': restore(); toggleBlock('h2'); break;
                    case 'h3': restore(); toggleBlock('h3'); break;
                    case 'quote': restore(); toggleBlock('blockquote'); break;
                    case 'ul': restore(); document.execCommand('insertUnorderedList'); break;
                    case 'ol': restore(); document.execCommand('insertOrderedList'); break;
                    case 'unlink': restore(); document.execCommand('unlink'); break;
                    case 'clear': restore(); document.execCommand('removeFormat'); document.execCommand('unlink'); document.execCommand('formatBlock', false, '<p>'); break;
                    case 'image': fileInput.click(); break;
                    case 'link': await addLink(); break;
                    case 'imageurl': await addImageUrl(); break;
                    case 'video': await addEmbed(); break;
                }
                sync(); save(); refreshState();
            }
            bar.addEventListener('click', function (e) {
                const b = e.target.closest('.rte-btn');
                if (b) run(b.dataset.cmd);
            });
            fileInput.addEventListener('change', function () { upload(fileInput.files[0]); fileInput.value = ''; });

            function refreshState() {
                if (!inArea(getSelection().anchorNode)) return;
                const block = (document.queryCommandValue('formatBlock') || '').toLowerCase().replace(/[<>]/g, '');
                const states = {
                    bold: document.queryCommandState('bold'),
                    italic: document.queryCommandState('italic'),
                    ul: document.queryCommandState('insertUnorderedList'),
                    ol: document.queryCommandState('insertOrderedList'),
                    h2: block === 'h2', h3: block === 'h3', quote: block === 'blockquote'
                };
                bar.querySelectorAll('[data-cmd]').forEach(function (b) {
                    if (b.dataset.cmd in states) b.classList.toggle('on', !!states[b.dataset.cmd]);
                });
            }
            document.addEventListener('selectionchange', refreshState);

            /* ---- editing behaviour ---- */
            area.addEventListener('click', function (e) {
                const x = e.target.closest('.rte-embed-x');
                if (!x) return;
                x.closest('figure').remove();
                if (!area.firstChild) area.innerHTML = '<p><br></p>';
                sync();
            });
            area.addEventListener('keydown', function (e) {
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); run('link'); }
            });
            area.addEventListener('paste', function (e) {
                const cd = e.clipboardData;
                if (!cd) return;
                e.preventDefault();
                const img = Array.prototype.slice.call(cd.files || []).filter(function (f) { return f.type.indexOf('image/') === 0; })[0];
                if (img) { upload(img); return; }
                cd.getData('text/plain').split(/\r?\n+/).map(function (s) { return s.trim(); }).filter(Boolean).forEach(function (l, i) {
                    if (i > 0) document.execCommand('insertParagraph');
                    document.execCommand('insertText', false, l);
                });
                sync();
            });
            area.addEventListener('drop', function (e) {
                const img = Array.prototype.slice.call((e.dataTransfer && e.dataTransfer.files) || []).filter(function (f) { return f.type.indexOf('image/') === 0; })[0];
                if (img) { e.preventDefault(); upload(img); }
            });
            area.addEventListener('input', sync);

            if (form) {
                form.addEventListener('submit', function (e) {
                    sync();
                    if (wasRequired && isEmptyNow()) {
                        e.preventDefault();
                        msg('Article content is required.', true);
                        area.focus();
                    }
                });
            }

            area.innerHTML = initialHtml(ta.value);
            sync();
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('textarea[name="full_content"]').forEach(enhance);
        });
    })();
    </script>
@endsection
