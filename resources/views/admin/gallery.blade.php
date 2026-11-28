@extends('admin.layout')
@section('title', 'Photo Gallery')

@section('content')
<div class="page-head">
    <div>
        <h1>Photo Gallery</h1>
        <p>Upload field work photos with Marathi and English captions &amp; categories.</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="document.getElementById('addGalleryPanel').classList.toggle('open')">+ Upload photo</button>
</div>

<div class="card add-panel {{ $errors->any() ? 'open' : '' }}" id="addGalleryPanel">
    <div class="card-header">
        <h2>Upload photo</h2>
        <button type="button" class="btn btn-outline btn-sm" onclick="document.getElementById('addGalleryPanel').classList.remove('open')">Close</button>
    </div>
    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
            <div class="field"><label>Caption (Marathi) *</label><input type="text" name="title_mr" required></div>
            <div class="field"><label>Caption (English)</label><input type="text" name="title_en"></div>
            <div class="field">
                <label>Category</label>
                <select name="category_preset" id="categoryPreset" onchange="document.getElementById('customCatFields').style.display = this.value === 'custom' ? 'grid' : 'none'">
                    <option value="">-- Select Category --</option>
                    @foreach ($categories as $key => $labels)
                        <option value="{{ $key }}">{{ $labels['mr'] }} ({{ $labels['en'] }})</option>
                    @endforeach
                    <option value="custom">+ Custom Category...</option>
                </select>
            </div>
            <div class="field"><label>Sort Order</label><input type="number" name="sort_order" value="0"></div>
        </div>
        <div class="form-grid" id="customCatFields" style="display:none;">
            <div class="field"><label>Custom Category (Marathi)</label><input type="text" name="category_mr" placeholder="उदा. पूर मदत"></div>
            <div class="field"><label>Custom Category (English)</label><input type="text" name="category_en" placeholder="e.g. Flood Relief"></div>
        </div>
        <div class="field"><label>Photo *</label><input type="file" name="image" accept="image/*" required></div>
        <button type="submit" class="btn btn-primary">Upload photo</button>
    </form>
</div>

<div class="card" style="padding: 8px 20px;">
    <div class="table-wrap">
        <table class="mobile-cards">
            <thead><tr><th>Photo</th><th>Caption (MR / EN)</th><th>Category</th><th>Status</th><th class="num">Actions</th></tr></thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td><img src="{{ $item->image_url }}" class="thumb" alt=""></td>
                        <td>
                            <strong>{{ $item->rawT('title', 'mr') }}</strong><br>
                            <span style="font-size:12px; color:var(--muted);">{{ $item->rawT('title', 'en') ?: '-' }}</span>
                        </td>
                        <td>
                            {{ $item->rawT('category', 'mr') ?: '-' }}<br>
                            <span style="font-size:12px; color:var(--muted);">{{ $item->rawT('category', 'en') ?: '' }}</span>
                        </td>
                        <td>
                            @if ($item->is_active)
                                <span class="pill pill-positive">Visible</span>
                            @else
                                <span class="pill pill-neutral">Hidden</span>
                            @endif
                        </td>
                        <td class="num">
                            <div style="display:inline-flex; gap:6px;">
                                <form action="{{ route('admin.gallery.toggle', $item) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-outline btn-sm">{{ $item->is_active ? 'Hide' : 'Show' }}</button>
                                </form>
                                <form action="{{ route('admin.gallery.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete photo?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger-ghost btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="color:var(--muted); padding:20px 12px;">No photos uploaded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
