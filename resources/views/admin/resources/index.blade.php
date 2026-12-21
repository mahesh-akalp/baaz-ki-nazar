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
@endsection
