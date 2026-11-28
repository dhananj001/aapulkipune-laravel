@extends('admin.layout')
@section('title', 'Photo Gallery')

@section('content')
<div class="card">
    <h3 style="margin-bottom:1rem;">Upload New Gallery Photo</h3>
    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
            <div class="field"><label>Caption / Title *</label><input type="text" name="title" required></div>
            <div class="field"><label>Category</label><input type="text" name="category" placeholder="उदा. पूर मदत / शिक्षण"></div>
            <div class="field"><label>Sort Order</label><input type="number" name="sort_order" value="0"></div>
        </div>
        <div class="field"><label>Photo *</label><input type="file" name="image" accept="image/*" required></div>
        <button type="submit" class="btn btn-primary">Upload Photo</button>
    </form>
</div>

<div class="card">
    <h3 style="margin-bottom:1rem;">Gallery Photos</h3>
    <table>
        <thead><tr><th>Photo</th><th>Caption</th><th>Category</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td><img src="{{ $item->image_url }}" class="thumb" alt=""></td>
                    <td>{{ $item->title }}</td>
                    <td>{{ $item->category ?? '—' }}</td>
                    <td>{{ $item->is_active ? 'Visible' : 'Hidden' }}</td>
                    <td style="display:flex; gap:0.5rem;">
                        <form action="{{ route('admin.gallery.toggle', $item) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="btn btn-outline btn-sm">{{ $item->is_active ? 'Hide' : 'Show' }}</button>
                        </form>
                        <form action="{{ route('admin.gallery.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete photo?')">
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

