@extends('admin.layout')
@section('title', 'About Showcase Slides')

@section('content')
<div class="card">
    <h3 style="margin-bottom:1rem;">Add New Showcase Slide</h3>
    <form action="{{ route('admin.slides.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
            <div class="field"><label>Thumbnail Title *</label><input type="text" name="title" required></div>
            <div class="field"><label>Thumbnail Subtitle</label><input type="text" name="subtitle"></div>
            <div class="field"><label>Overlay Tag *</label><input type="text" name="tag" required></div>
            <div class="field"><label>Sort Order</label><input type="number" name="sort_order" value="0"></div>
        </div>
        <div class="field"><label>Description *</label><input type="text" name="description" required></div>
        <div class="field"><label>Image *</label><input type="file" name="image" accept="image/*" required></div>
        <button type="submit" class="btn btn-primary">Add Slide</button>
    </form>
</div>

<div class="card">
    <h3 style="margin-bottom:1rem;">Existing Slides</h3>
    <table>
        <thead><tr><th>Image</th><th>Title</th><th>Tag</th><th>Description</th><th>Action</th></tr></thead>
        <tbody>
            @foreach ($slides as $slide)
                <tr>
                    <td><img src="{{ $slide->image_url }}" class="thumb" alt=""></td>
                    <td><strong>{{ $slide->title }}</strong><br><small>{{ $slide->subtitle }}</small></td>
                    <td>{{ $slide->tag }}</td>
                    <td>{{ $slide->description }}</td>
                    <td>
                        <form action="{{ route('admin.slides.destroy', $slide) }}" method="POST" onsubmit="return confirm('Delete this slide?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

