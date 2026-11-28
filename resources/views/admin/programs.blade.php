@extends('admin.layout')
@section('title', 'Programs (कार्यक्षेत्र)')

@section('content')
<div class="card">
    <h3 style="margin-bottom:1rem;">Add New Program</h3>
    <form action="{{ route('admin.programs.store') }}" method="POST">
        @csrf
        <div class="form-grid">
            <div class="field"><label>Icon (Emoji) *</label><input type="text" name="icon" value="🎓" required></div>
            <div class="field"><label>Title *</label><input type="text" name="title" required></div>
            <div class="field"><label>Sort Order</label><input type="number" name="sort_order" value="0"></div>
        </div>
        <div class="field"><label>Description *</label><textarea name="description" rows="2" required></textarea></div>
        <div class="field"><label>Bullet Points (one per line)</label><textarea name="features_text" rows="3"></textarea></div>
        <button type="submit" class="btn btn-primary">Add Program</button>
    </form>
</div>

<div class="card">
    <h3 style="margin-bottom:1rem;">Existing Programs</h3>
    @foreach ($programs as $program)
        <form action="{{ route('admin.programs.update', $program) }}" method="POST" style="border-bottom:1px solid var(--border); padding-bottom:1rem; margin-bottom:1rem;">
            @csrf @method('PUT')
            <div class="form-grid">
                <div class="field"><label>Icon</label><input type="text" name="icon" value="{{ $program->icon }}" required></div>
                <div class="field"><label>Title</label><input type="text" name="title" value="{{ $program->title }}" required></div>
                <div class="field"><label>Sort Order</label><input type="number" name="sort_order" value="{{ $program->sort_order }}"></div>
            </div>
            <div class="field"><label>Description</label><textarea name="description" rows="2" required>{{ $program->description }}</textarea></div>
            <div class="field"><label>Bullet Points (one per line)</label><textarea name="features_text" rows="3">{{ implode("\n", $program->features ?? []) }}</textarea></div>
            <div style="display:flex; gap:0.75rem; align-items:center;">
                <label><input type="checkbox" name="is_active" value="1" @checked($program->is_active)> Active</label>
                <button type="submit" class="btn btn-primary btn-sm">Update</button>
            </div>
        </form>
        <form action="{{ route('admin.programs.destroy', $program) }}" method="POST" style="margin-bottom:1.5rem;" onsubmit="return confirm('Delete this program?')">
            @csrf @method('DELETE')
            <button class="btn btn-danger btn-sm">Delete "{{ $program->title }}"</button>
        </form>
    @endforeach
</div>
@endsection

