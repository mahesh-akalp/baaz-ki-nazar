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
                            @endphp
                            <td>@if(is_bool($cell)){{ $cell ? 'Yes' : 'No' }}@elseif(is_array($cell)){{ \Illuminate\Support\Str::limit(json_encode($cell), 120) }}@else{{ \Illuminate\Support\Str::limit((string)$cell, 180) }}@endif</td>
                        @endforeach
                        <td><div class="inline-actions">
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
                            <form method="post" action="{{ route('admin.resources.destroy', [$resource, $item->id]) }}" onsubmit="return confirm('Delete this item?')">@csrf @method('DELETE')<button class="admin-button danger">Delete</button></form>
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
        .rte{grid-column:1/-1;border:1px solid #c5d0d5;border-radius:8px;background:#fff;overflow:hidden}
        .rte:focus-within{border-color:#e10600;box-shadow:0 0 0 3px rgba(225,6,0,.14)}
        .rte-bar{display:flex;flex-wrap:wrap;gap:4px;padding:8px;background:#f7f9fa;border-bottom:1px solid #dce3e7}
        .rte-sep{width:1px;background:#dce3e7;margin:2px 4px}
        .rte-btn{min-width:34px;height:32px;padding:0 9px;border:1px solid transparent;border-radius:6px;background:transparent;font:700 13px Arial,sans-serif;color:#243541;cursor:pointer}
        .rte-btn:hover{background:#e8edf0}
        .rte-btn.on{background:#e10600;color:#fff}
        .rte-area{min-height:360px;max-height:70vh;overflow:auto;padding:16px 18px;font:16px/1.7 Georgia,'Times New Roman',serif;color:#1c2a33;outline:none}
        .rte-area.is-empty:before{content:attr(data-placeholder);position:absolute;color:#8a99a3;pointer-events:none}
        .rte-area p{margin:0 0 1em}
        .rte-area h2{font-size:1.45em;line-height:1.3;margin:1.2em 0 .5em}
        .rte-area h3{font-size:1.2em;line-height:1.3;margin:1.1em 0 .5em}
        .rte-area ul,.rte-area ol{margin:0 0 1em;padding-left:1.5em}
        .rte-area blockquote{margin:1em 0;padding:8px 16px;border-left:4px solid #e10600;background:#f7f9fa;font-style:italic}
        .rte-area a{color:#e10600;text-decoration:underline}
        .rte-area img{display:block;max-width:100%;height:auto;margin:12px 0;border-radius:6px}
        .rte-foot{display:flex;justify-content:space-between;gap:10px;padding:6px 12px;border-top:1px solid #e8edf0;background:#fafbfc;font-size:12px;color:#5e707b}
        .rte-msg.err{color:#a5272d;font-weight:700}
    </style>

    <script>
    (function () {
        const UPLOAD_URL = @json(\Illuminate\Support\Facades\Route::has('admin.editor-image') ? route('admin.editor-image') : '');
        try { document.execCommand('defaultParagraphSeparator', false, 'p'); } catch (e) {}

        const esc = s => String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        const BLOCKS = /<\/?(p|div|br|ul|ol|li|h[1-6]|blockquote|table|figure)\b/i;

        // Safe parsing of existing content (nothing runs while it is parsed)
        function scrub(html) {
            const doc = new DOMParser().parseFromString('<body>' + html + '</body>', 'text/html');
            doc.querySelectorAll('script,style,iframe,object,embed,form,link,meta,svg,math,noscript').forEach(n => n.remove());
            doc.body.querySelectorAll('*').forEach(el => {
                Array.from(el.attributes).forEach(a => {
                    const n = a.name.toLowerCase();
                    if (n.startsWith('on') || ((n === 'href' || n === 'src') && /^\s*(javascript|data|vbscript):/i.test(a.value))) {
                        el.removeAttribute(a.name);
                    }
                });
            });
            return doc.body.innerHTML;
        }

        function initialHtml(raw) {
            raw = (raw || '').trim();
            if (!raw) return '<p><br></p>';
            if (BLOCKS.test(raw)) return scrub(raw);
            // old plain-text article: every line becomes a paragraph
            return raw.split(/\r?\n+/).map(s => s.trim()).filter(Boolean).map(s => '<p>' + esc(s) + '</p>').join('');
        }

        function enhance(ta) {
            if (ta.dataset.rte) return;
            ta.dataset.rte = '1';

            const label = ta.closest('label') || ta.parentNode;
            const form = ta.closest('form');
            const wasRequired = ta.required;
            ta.required = false;
            ta.style.display = 'none';

            const wrap = document.createElement('div');
            wrap.className = 'rte';
            wrap.innerHTML =
                '<div class="rte-bar" role="toolbar" aria-label="Text formatting">' +
                    '<button type="button" class="rte-btn" data-cmd="undo" title="Undo (Ctrl+Z)">↶</button>' +
                    '<button type="button" class="rte-btn" data-cmd="redo" title="Redo (Ctrl+Y)">↷</button>' +
                    '<span class="rte-sep"></span>' +
                    '<button type="button" class="rte-btn" data-cmd="bold" title="Bold (Ctrl+B)"><b>B</b></button>' +
                    '<button type="button" class="rte-btn" data-cmd="italic" title="Italic (Ctrl+I)"><i>I</i></button>' +
                    '<span class="rte-sep"></span>' +
                    '<button type="button" class="rte-btn" data-cmd="h2" title="Heading">H2</button>' +
                    '<button type="button" class="rte-btn" data-cmd="ul" title="Bullet list">• List</button>' +
                    '<button type="button" class="rte-btn" data-cmd="quote" title="Quote">❝</button>' +
                    '<span class="rte-sep"></span>' +
                    '<button type="button" class="rte-btn" data-cmd="link" title="Add link to the selected text">🔗 Link</button>' +
                    '<button type="button" class="rte-btn" data-cmd="unlink" title="Remove link">Unlink</button>' +
                    '<span class="rte-sep"></span>' +
                    '<button type="button" class="rte-btn" data-cmd="image" title="Upload an image">🖼 Image</button>' +
                    '<button type="button" class="rte-btn" data-cmd="imageurl" title="Insert an image from a web address">Image URL</button>' +
                '</div>' +
                '<div class="rte-area" contenteditable="true" spellcheck="true" data-placeholder="Write the story here. Press Enter for a new paragraph."></div>' +
                '<div class="rte-foot"><span class="rte-count"></span><span class="rte-msg"></span></div>' +
                '<input type="file" accept="image/jpeg,image/png,image/webp,image/gif" hidden>';
            label.after(wrap);

            const bar = wrap.querySelector('.rte-bar');
            const area = wrap.querySelector('.rte-area');
            const count = wrap.querySelector('.rte-count');
            const msgEl = wrap.querySelector('.rte-msg');
            const fileInput = wrap.querySelector('input[type=file]');

            const msg = (t, err) => { msgEl.textContent = t || ''; msgEl.className = 'rte-msg' + (err ? ' err' : ''); };
            const emptyNow = () => !area.textContent.replace(/\u00a0/g, ' ').trim() && !area.querySelector('img');

            function sync() {
                const empty = emptyNow();
                ta.value = empty ? '' : area.innerHTML;
                area.classList.toggle('is-empty', empty);
                count.textContent = (area.textContent.trim().match(/\S+/g) || []).length + ' words';
            }

            // keep the caret position while toolbar buttons / dialogs are used
            let saved = null;
            const inArea = n => !!n && area.contains(n.nodeType === 3 ? n.parentNode : n);
            function save() {
                const s = getSelection();
                if (s.rangeCount && inArea(s.anchorNode)) saved = s.getRangeAt(0).cloneRange();
            }
            function restore() {
                area.focus();
                if (saved) { const s = getSelection(); s.removeAllRanges(); s.addRange(saved); }
            }
            ['keyup', 'mouseup', 'focus', 'input'].forEach(ev => area.addEventListener(ev, save));
            bar.addEventListener('mousedown', e => { if (e.target.closest('.rte-btn')) e.preventDefault(); });

            function toggleBlock(tag) {
                const cur = (document.queryCommandValue('formatBlock') || '').toLowerCase().replace(/[<>]/g, '');
                document.execCommand('formatBlock', false, '<' + (cur === tag ? 'p' : tag) + '>');
            }

            function addLink() {
                let url = prompt('Link address (https://…)', 'https://');
                if (!url) return;
                url = url.trim();
                if (!/^(https?:\/\/|mailto:|tel:)/i.test(url)) url = 'https://' + url;
                restore();
                if (getSelection().isCollapsed) {
                    document.execCommand('insertHTML', false, '<a href="' + esc(url) + '">' + esc(url.replace(/^(https?:\/\/|mailto:|tel:)/i, '')) + '</a>');
                } else {
                    document.execCommand('createLink', false, url);
                }
                area.querySelectorAll('a[href]').forEach(a => { a.target = '_blank'; a.rel = 'noopener noreferrer'; });
            }

            function insertImage(url) {
                const alt = prompt('Short description of the picture (optional, helps readers and Google)') || '';
                restore();
                document.execCommand('insertHTML', false, '<img src="' + esc(url) + '" alt="' + esc(alt) + '">');
                sync();
            }

            function addImageUrl() {
                const url = (prompt('Image address (https://…)', 'https://') || '').trim();
                if (/^https?:\/\//i.test(url)) insertImage(url);
            }

            async function upload(file) {
                if (!file || !file.type.startsWith('image/')) return;
                if (!UPLOAD_URL) { msg('Image upload is not set up yet (route missing).', true); return; }
                if (file.size > 5 * 1024 * 1024) { msg('Image is larger than 5 MB.', true); return; }
                msg('Uploading image…');
                const fd = new FormData();
                fd.append('image', file);
                const tokenEl = form ? form.querySelector('input[name="_token"]') : null;
                fd.append('_token', tokenEl ? tokenEl.value : '');
                try {
                    const res = await fetch(UPLOAD_URL, {
                        method: 'POST', body: fd, credentials: 'same-origin',
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok || !data.url) throw new Error(data.message || 'Upload failed');
                    msg('');
                    insertImage(data.url);
                } catch (e) {
                    msg(e.message, true);
                }
            }

            function run(cmd) {
                restore();
                switch (cmd) {
                    case 'undo': case 'redo': case 'bold': case 'italic': case 'unlink':
                        document.execCommand(cmd); break;
                    case 'h2': toggleBlock('h2'); break;
                    case 'quote': toggleBlock('blockquote'); break;
                    case 'ul': document.execCommand('insertUnorderedList'); break;
                    case 'link': addLink(); break;
                    case 'image': fileInput.click(); break;
                    case 'imageurl': addImageUrl(); break;
                }
                sync(); save();
            }

            bar.addEventListener('click', e => {
                const b = e.target.closest('.rte-btn');
                if (b) run(b.dataset.cmd);
            });
            fileInput.addEventListener('change', () => { upload(fileInput.files[0]); fileInput.value = ''; });

            // paste: images are uploaded, text becomes clean paragraphs
            area.addEventListener('paste', e => {
                const cd = e.clipboardData;
                if (!cd) return;
                e.preventDefault();
                const img = Array.from(cd.files || []).find(f => f.type.startsWith('image/'));
                if (img) { upload(img); return; }
                const lines = cd.getData('text/plain').split(/\r?\n+/).map(s => s.trim()).filter(Boolean);
                lines.forEach((l, i) => {
                    if (i > 0) document.execCommand('insertParagraph');
                    document.execCommand('insertText', false, l);
                });
                sync();
            });
            area.addEventListener('drop', e => {
                const img = Array.from((e.dataTransfer && e.dataTransfer.files) || []).find(f => f.type.startsWith('image/'));
                if (img) { e.preventDefault(); upload(img); }
            });

            area.addEventListener('input', sync);
            document.addEventListener('selectionchange', () => {
                if (!inArea(getSelection().anchorNode)) return;
                ['bold', 'italic'].forEach(c => {
                    const b = bar.querySelector('[data-cmd="' + c + '"]');
                    if (b) b.classList.toggle('on', document.queryCommandState(c));
                });
            });

            if (form) {
                form.addEventListener('submit', e => {
                    sync();
                    if (wasRequired && emptyNow()) {
                        e.preventDefault();
                        msg('Article content is required.', true);
                        area.focus();
                    }
                });
            }

            area.innerHTML = initialHtml(ta.value);
            sync();
        }

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('textarea[name="full_content"]').forEach(enhance);
        });
    })();
    </script>
@endsection
