@extends('admin.layout')
@section('title', 'Trustees & Pillars')

@section('content')
<div class="page-head">
    <div>
        <h1>Trustees &amp; Pillars</h1>
        <p>Manage governing body members and honorable pillars in Marathi and English.</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="document.getElementById('addTrusteePanel').classList.toggle('open')">+ Add member</button>
</div>

<div class="card add-panel {{ $errors->any() ? 'open' : '' }}" id="addTrusteePanel">
    <div class="card-header">
        <h2>Add member</h2>
        <button type="button" class="btn btn-outline btn-sm" onclick="document.getElementById('addTrusteePanel').classList.remove('open')">Close</button>
    </div>
    <form action="{{ route('admin.trustees.store') }}" method="POST">
        @csrf
        <div class="form-grid">
            <div class="field">
                <label>Type *</label>
                <select name="type">
                    <option value="governing_body">Governing Body (कार्यकारिणी)</option>
                    <option value="pillar">Pillar (आधारस्तंभ)</option>
                </select>
            </div>
            <div class="field"><label>Name (Marathi) *</label><input type="text" name="name_mr" required></div>
            <div class="field"><label>Name (English)</label><input type="text" name="name_en"></div>
            <div class="field"><label>Role (Marathi)</label><input type="text" name="role_mr"></div>
            <div class="field"><label>Role (English)</label><input type="text" name="role_en"></div>
            <div class="field"><label>Note (Marathi)</label><input type="text" name="note_mr"></div>
            <div class="field"><label>Note (English)</label><input type="text" name="note_en"></div>
            <div class="field"><label>Initials (2 letters)</label><input type="text" name="initials" maxlength="5"></div>
            <div class="field"><label>Sort Order</label><input type="number" name="sort_order" value="0"></div>
        </div>
        <button type="submit" class="btn btn-primary">Add member</button>
    </form>
</div>

<div class="card" style="padding: 8px 20px;">
    <div class="table-wrap">
        <table class="mobile-cards">
            <thead><tr><th>Group</th><th>Name (MR / EN)</th><th>Role</th><th>Note</th><th class="num">Action</th></tr></thead>
            <tbody>
                @forelse ($trustees as $t)
                    <tr>
                        <td>
                            @if ($t->type === 'governing_body')
                                <span class="pill pill-accent">कार्यकारिणी</span>
                            @else
                                <span class="pill pill-neutral">आधारस्तंभ</span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $t->rawT('name', 'mr') }}</strong><br>
                            <span style="font-size:12px; color:var(--muted);">{{ $t->rawT('name', 'en') ?: '-' }}</span>
                        </td>
                        <td>{{ $t->rawT('role', 'mr') ?: '-' }}</td>
                        <td>{{ $t->rawT('note', 'mr') ?: '-' }}</td>
                        <td class="num">
                            <form action="{{ route('admin.trustees.destroy', $t) }}" method="POST" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger-ghost btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="color:var(--muted); padding:20px 12px;">No members added yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
