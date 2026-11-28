@extends('admin.layout')
@section('title', 'Programs')

@section('content')
<div class="page-head">
    <div>
        <h1>Programs (कार्यक्षेत्र)</h1>
        <p>Manage the key work area cards in Marathi and English.</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="document.getElementById('addProgramPanel').classList.toggle('open')">+ Add program</button>
</div>

<div class="card add-panel {{ $errors->any() ? 'open' : '' }}" id="addProgramPanel">
    <div class="card-header">
        <h2>Add program</h2>
        <button type="button" class="btn btn-outline btn-sm" onclick="document.getElementById('addProgramPanel').classList.remove('open')">Close</button>
    </div>
    <form action="{{ route('admin.programs.store') }}" method="POST">
        @csrf
        <div class="form-grid">
            <div class="field"><label>Icon *</label><input type="text" name="icon" value="🎓" required></div>
            <div class="field"><label>Title (Marathi) *</label><input type="text" name="title_mr" required></div>
            <div class="field"><label>Title (English)</label><input type="text" name="title_en"></div>
            <div class="field"><label>Sort Order</label><input type="number" name="sort_order" value="0"></div>
        </div>
        <div class="form-grid">
            <div class="field"><label>Description (Marathi) *</label><textarea name="description_mr" rows="2" required></textarea></div>
            <div class="field"><label>Description (English)</label><textarea name="description_en" rows="2"></textarea></div>
        </div>
        <div class="form-grid">
            <div class="field"><label>Bullet Points (Marathi, one per line)</label><textarea name="features_mr" rows="3"></textarea></div>
            <div class="field"><label>Bullet Points (English, one per line)</label><textarea name="features_en" rows="3"></textarea></div>
        </div>
        <button type="submit" class="btn btn-primary">Add program</button>
    </form>
</div>

<div class="card">
    <div class="card-header"><h2>Published programs</h2></div>
    @forelse ($programs as $program)
        <div style="border-bottom:1px solid var(--rule); padding-bottom:20px; margin-bottom:20px;">
            <form action="{{ route('admin.programs.update', $program) }}" method="POST">
                @csrf @method('PUT')
                <div class="form-grid">
                    <div class="field"><label>Icon</label><input type="text" name="icon" value="{{ $program->icon }}" required></div>
                    <div class="field"><label>Title (Marathi)</label><input type="text" name="title_mr" value="{{ $program->rawT('title', 'mr') }}" required></div>
                    <div class="field"><label>Title (English)</label><input type="text" name="title_en" value="{{ $program->rawT('title', 'en') }}"></div>
                    <div class="field"><label>Sort Order</label><input type="number" name="sort_order" value="{{ $program->sort_order }}"></div>
                </div>
                <div class="form-grid">
                    <div class="field"><label>Description (Marathi)</label><textarea name="description_mr" rows="2" required>{{ $program->rawT('description', 'mr') }}</textarea></div>
                    <div class="field"><label>Description (English)</label><textarea name="description_en" rows="2">{{ $program->rawT('description', 'en') }}</textarea></div>
                </div>
                <div class="form-grid">
                    <div class="field"><label>Bullets (Marathi)</label><textarea name="features_mr" rows="3">{{ implode("\n", is_array($program->rawT('features', 'mr')) ? $program->rawT('features', 'mr') : []) }}</textarea></div>
                    <div class="field"><label>Bullets (English)</label><textarea name="features_en" rows="3">{{ implode("\n", is_array($program->rawT('features', 'en')) ? $program->rawT('features', 'en') : []) }}</textarea></div>
                </div>
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <label style="display:inline-flex; align-items:center; gap:6px; font-size:13px;">
                        <input type="checkbox" name="is_active" value="1" @checked($program->is_active)> Visible on homepage
                    </label>
                    <button type="submit" class="btn btn-primary btn-sm">Save changes</button>
                </div>
            </form>
            <form action="{{ route('admin.programs.destroy', $program) }}" method="POST" style="margin-top:8px;" onsubmit="return confirm('Delete this program?')">
                @csrf @method('DELETE')
                <button class="btn btn-danger-ghost btn-sm">Delete program</button>
            </form>
        </div>
    @empty
        <p style="color:var(--muted);">No programs added yet.</p>
    @endforelse
</div>
@endsection
