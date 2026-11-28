@extends('admin.layout')
@section('title', 'Trustees & Pillars')

@section('content')
<div class="card">
    <h3 style="margin-bottom:1rem;">Add Trustee or Pillar (आधारस्तंभ)</h3>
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
            <div class="field"><label>Full Name *</label><input type="text" name="name" required></div>
            <div class="field"><label>Role (for Governing Body)</label><input type="text" name="role"></div>
            <div class="field"><label>Note</label><input type="text" name="note"></div>
            <div class="field"><label>Initials (2 letters)</label><input type="text" name="initials" maxlength="5"></div>
            <div class="field"><label>Sort Order</label><input type="number" name="sort_order" value="0"></div>
        </div>
        <button type="submit" class="btn btn-primary">Add Member</button>
    </form>
</div>

<div class="card">
    <h3 style="margin-bottom:1rem;">Current Members</h3>
    <table>
        <thead><tr><th>Type</th><th>Name</th><th>Role</th><th>Note</th><th>Action</th></tr></thead>
        <tbody>
            @foreach ($trustees as $t)
                <tr>
                    <td>{{ $t->type === 'governing_body' ? 'कार्यकारिणी' : 'आधारस्तंभ' }}</td>
                    <td><strong>{{ $t->name }}</strong></td>
                    <td>{{ $t->role ?? '—' }}</td>
                    <td>{{ $t->note ?? '—' }}</td>
                    <td>
                        <form action="{{ route('admin.trustees.destroy', $t) }}" method="POST" onsubmit="return confirm('Delete?')">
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

