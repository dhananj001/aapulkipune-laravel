@extends('admin.layout')
@section('title', 'About Showcase Slides')

@section('content')
<div class="page-head">
    <div>
        <h1>About Slides</h1>
        <p>Manage the interactive photo showcase in Marathi and English.</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="document.getElementById('addSlidePanel').classList.toggle('open')">+ Add slide</button>
</div>

<div class="card add-panel {{ $errors->any() ? 'open' : '' }}" id="addSlidePanel">
    <div class="card-header">
        <h2>Add showcase slide</h2>
        <button type="button" class="btn btn-outline btn-sm" onclick="document.getElementById('addSlidePanel').classList.remove('open')">Close</button>
    </div>
    <form action="{{ route('admin.slides.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
            <div class="field"><label>Title (Marathi) *</label><input type="text" name="title_mr" required></div>
            <div class="field"><label>Title (English)</label><input type="text" name="title_en"></div>
            <div class="field"><label>Subtitle (Marathi)</label><input type="text" name="subtitle_mr"></div>
            <div class="field"><label>Subtitle (English)</label><input type="text" name="subtitle_en"></div>
            <div class="field"><label>Tag (Marathi) *</label><input type="text" name="tag_mr" required></div>
            <div class="field"><label>Tag (English)</label><input type="text" name="tag_en"></div>
            <div class="field"><label>Sort Order</label><input type="number" name="sort_order" value="0"></div>
        </div>
        <div class="form-grid">
            <div class="field"><label>Description (Marathi) *</label><input type="text" name="description_mr" required></div>
            <div class="field"><label>Description (English)</label><input type="text" name="description_en"></div>
        </div>
        <div class="field"><label>Image *</label><input type="file" name="image" accept="image/*" required></div>
        <button type="submit" class="btn btn-primary">Add slide</button>
    </form>
</div>

<div class="card" style="padding: 8px 20px;">
    <div class="table-wrap">
        <table class="mobile-cards">
            <thead><tr><th>Photo</th><th>Title (MR / EN)</th><th>Tag</th><th>Description</th><th class="num">Action</th></tr></thead>
            <tbody>
                @forelse ($slides as $slide)
                    <tr>
                        <td><img src="{{ $slide->image_url }}" class="thumb" alt=""></td>
                        <td>
                            <strong>{{ $slide->rawT('title', 'mr') }}</strong><br>
                            <span style="font-size:12px; color:var(--muted);">{{ $slide->rawT('title', 'en') ?: '-' }}</span>
                        </td>
                        <td><span class="pill pill-neutral">{{ $slide->rawT('tag', 'mr') }}</span></td>
                        <td>{{ $slide->rawT('description', 'mr') }}</td>
                        <td class="num">
                            <form action="{{ route('admin.slides.destroy', $slide) }}" method="POST" onsubmit="return confirm('Delete this slide?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger-ghost btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="color:var(--muted); padding:20px 12px;">No slides added yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
