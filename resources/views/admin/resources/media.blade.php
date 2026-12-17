@extends('admin.layouts.app')

@section('title', 'Media library')

@section('content')
    <header class="admin-top"><h1>Media library</h1></header>
    <section class="panel">
        <h2>Upload media</h2>
        <form method="post" action="{{ route('admin.media.upload') }}" enctype="multipart/form-data" class="field">
            @csrf
            <input type="file" name="file" accept="image/jpeg,image/png,image/webp,image/gif,video/mp4,application/pdf" required>
            <button class="admin-button" style="justify-self:start">Upload</button>
        </form>
    </section>
    <section class="panel data-table-wrap">
        <table class="data-table"><thead><tr><th>Preview</th><th>Filename</th><th>Type</th><th>Size</th><th>Path</th><th>Actions</th></tr></thead><tbody>
            @forelse($items as $item)
                <tr><td>@if(str_starts_with($item->mime_type ?? '', 'image/'))<img src="/{{ $item->filepath }}" alt="" style="width:72px;height:52px;object-fit:cover">@endif</td><td>{{ $item->filename }}</td><td>{{ $item->mime_type }}</td><td>{{ number_format(($item->size ?? 0) / 1024, 1) }} KB</td><td><code>{{ $item->filepath }}</code></td><td><form method="post" action="{{ route('admin.media.delete', $item->id) }}" onsubmit="return confirm('Delete this file?')">@csrf @method('DELETE')<button class="admin-button danger">Delete</button></form></td></tr>
            @empty<tr><td colspan="6">No media uploaded.</td></tr>@endforelse
        </tbody></table>
        <div class="pagination">{{ $items->links() }}</div>
    </section>
@endsection