@extends('admin.layout')
@section('title', 'Trustees & Pillars')

@section('content')
<div class="page-head">
    <div>
        <h1>Trustees &amp; Pillars</h1>
        <p>Manage governing body members and chief mentors in Marathi and English, including profile photos.</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="document.getElementById('addTrusteePanel').classList.toggle('open')">+ Add member</button>
</div>

<div class="card add-panel {{ $errors->any() ? 'open' : '' }}" id="addTrusteePanel">
    <div class="card-header">
        <h2>Add member</h2>
        <button type="button" class="btn btn-outline btn-sm" onclick="document.getElementById('addTrusteePanel').classList.remove('open')">Close</button>
    </div>
    <form action="{{ route('admin.trustees.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
            <div class="field">
                <label>Type *</label>
                <select name="type">
                    <option value="governing_body">Governing Body (कार्यकारी मंडळ)</option>
                    <option value="pillar">Chief Mentor (प्रमुख मार्गदर्शक)</option>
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
            <div class="field"><label>Profile Photo</label><input type="file" name="photo" accept="image/*"></div>
        </div>
        <button type="submit" class="btn btn-primary">Add member</button>
    </form>
</div>

<div class="card" style="padding: 8px 20px;">
    <div class="table-wrap">
        <table class="mobile-cards">
            <thead><tr><th>Group</th><th>Member</th><th>Role</th><th>Note</th><th class="num">Action</th></tr></thead>
            <tbody>
                @forelse ($trustees as $t)
                    @php
                        $payload = [
                            'update_url' => route('admin.trustees.update', $t),
                            'type' => $t->type,
                            'name_mr' => $t->rawT('name', 'mr'),
                            'name_en' => $t->rawT('name', 'en'),
                            'role_mr' => $t->rawT('role', 'mr'),
                            'role_en' => $t->rawT('role', 'en'),
                            'note_mr' => $t->rawT('note', 'mr'),
                            'note_en' => $t->rawT('note', 'en'),
                            'initials' => $t->initials ?? '',
                            'sort_order' => $t->sort_order,
                            'is_active' => $t->is_active,
                            'photo_url' => $t->photo_url,
                        ];
                    @endphp
                    <tr>
                        <td>
                            @if ($t->type === 'governing_body')
                                <span class="pill pill-accent">कार्यकारी</span>
                            @else
                                <span class="pill pill-neutral">मार्गदर्शक</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div style="width:40px; height:40px; border-radius:50%; overflow:hidden; flex-shrink:0; background:#FBEAE8; color:#C0392B; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:13px; border:1px solid rgba(0,0,0,0.08);">
                                    @if ($t->photo_url)
                                        <img src="{{ $t->photo_url }}" alt="{{ $t->rawT('name', 'mr') }}" style="width:100%; height:100%; object-fit:cover; object-position:center 18%; display:block;">
                                    @else
                                        {{ $t->initials ?: mb_substr($t->rawT('name', 'mr'), 0, 2) }}
                                    @endif
                                </div>
                                <div>
                                    <strong>{{ $t->rawT('name', 'mr') }}</strong><br>
                                    <span style="font-size:12px; color:var(--muted);">{{ $t->rawT('name', 'en') ?: '-' }}</span>
                                </div>
                            </div>
                        </td>
                        <td>{{ $t->rawT('role', 'mr') ?: '-' }}</td>
                        <td>{{ $t->rawT('note', 'mr') ?: '-' }}</td>
                        <td class="num">
                            <div style="display:inline-flex; align-items:center; gap:8px;">
                                <button type="button" class="btn btn-outline btn-sm" onclick='openEditTrustee(@json($payload))'>Edit</button>
                                <form action="{{ route('admin.trustees.destroy', $t) }}" method="POST" onsubmit="return confirm('Delete?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger-ghost btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="color:var(--muted); padding:20px 12px;">No members added yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Edit Member Modal -->
<div id="editTrusteeModal" style="display:none; position:fixed; inset:0; z-index:999; background:rgba(15,13,12,0.55); padding:16px; align-items:center; justify-content:center; overflow-y:auto;" onclick="if (event.target === this) closeEditTrustee()">
    <div class="card" style="width:100%; max-width:680px; margin:auto; max-height:92vh; overflow-y:auto;">
        <div class="card-header">
            <h2>Edit member</h2>
            <button type="button" class="btn btn-outline btn-sm" onclick="closeEditTrustee()">Close</button>
        </div>
        <form id="editTrusteeForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div style="display:flex; align-items:center; gap:14px; margin-bottom:16px; padding:12px; background:#FAF8F5; border-radius:12px; border:1px solid var(--rule);">
                <div id="editPhotoPreviewBox" style="width:68px; height:68px; border-radius:50%; overflow:hidden; flex-shrink:0; background:#FBEAE8; color:#C0392B; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:20px; border:2px solid #FFFFFF; box-shadow:0 2px 8px rgba(0,0,0,0.08);">
                    <span id="editInitialsPreview">--</span>
                    <img id="editPhotoPreviewImg" src="" alt="Preview" style="display:none; width:100%; height:100%; object-fit:cover; object-position:center 18%;">
                </div>
                <div style="flex:1; min-width:0;">
                    <div class="field" style="margin-bottom:6px;">
                        <label>Profile Photo (Face auto-framed in circle)</label>
                        <input type="file" name="photo" id="editPhotoInput" accept="image/*" onchange="previewEditPhoto(this)">
                    </div>
                    <label id="removePhotoWrap" style="display:none; align-items:center; gap:6px; font-size:12px; color:var(--muted); cursor:pointer;">
                        <input type="checkbox" name="remove_photo" id="editRemovePhoto" value="1"> Remove current photo
                    </label>
                </div>
            </div>

            <div class="form-grid">
                <div class="field">
                    <label>Type *</label>
                    <select name="type" id="editType">
                        <option value="governing_body">Governing Body (कार्यकारी मंडळ)</option>
                        <option value="pillar">Chief Mentor (प्रमुख मार्गदर्शक)</option>
                    </select>
                </div>
                <div class="field"><label>Name (Marathi) *</label><input type="text" name="name_mr" id="editNameMr" required></div>
                <div class="field"><label>Name (English)</label><input type="text" name="name_en" id="editNameEn"></div>
                <div class="field"><label>Role (Marathi)</label><input type="text" name="role_mr" id="editRoleMr"></div>
                <div class="field"><label>Role (English)</label><input type="text" name="role_en" id="editRoleEn"></div>
                <div class="field"><label>Note (Marathi)</label><input type="text" name="note_mr" id="editNoteMr"></div>
                <div class="field"><label>Note (English)</label><input type="text" name="note_en" id="editNoteEn"></div>
                <div class="field"><label>Initials (2 letters)</label><input type="text" name="initials" id="editInitials" maxlength="5"></div>
                <div class="field"><label>Sort Order</label><input type="number" name="sort_order" id="editSortOrder" value="0"></div>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:8px;">
                <label style="display:inline-flex; align-items:center; gap:6px; font-size:13px;">
                    <input type="checkbox" name="is_active" id="editIsActive" value="1" checked> Visible on website
                </label>
                <div style="display:flex; gap:8px;">
                    <button type="button" class="btn btn-outline" onclick="closeEditTrustee()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function openEditTrustee(data) {
    const modal = document.getElementById('editTrusteeModal');
    const form = document.getElementById('editTrusteeForm');
    form.action = data.update_url;

    document.getElementById('editType').value = data.type || 'governing_body';
    document.getElementById('editNameMr').value = data.name_mr || '';
    document.getElementById('editNameEn').value = data.name_en || '';
    document.getElementById('editRoleMr').value = data.role_mr || '';
    document.getElementById('editRoleEn').value = data.role_en || '';
    document.getElementById('editNoteMr').value = data.note_mr || '';
    document.getElementById('editNoteEn').value = data.note_en || '';
    document.getElementById('editInitials').value = data.initials || '';
    document.getElementById('editSortOrder').value = data.sort_order ?? 0;
    document.getElementById('editIsActive').checked = !!data.is_active;
    document.getElementById('editPhotoInput').value = '';
    document.getElementById('editRemovePhoto').checked = false;

    const img = document.getElementById('editPhotoPreviewImg');
    const init = document.getElementById('editInitialsPreview');
    const removeWrap = document.getElementById('removePhotoWrap');
    init.textContent = data.initials || (data.name_mr ? data.name_mr.slice(0, 2) : '--');

    if (data.photo_url) {
        img.src = data.photo_url;
        img.style.display = 'block';
        init.style.display = 'none';
        removeWrap.style.display = 'inline-flex';
    } else {
        img.src = '';
        img.style.display = 'none';
        init.style.display = 'block';
        removeWrap.style.display = 'none';
    }

    modal.style.display = 'flex';
}

function closeEditTrustee() {
    document.getElementById('editTrusteeModal').style.display = 'none';
}

function previewEditPhoto(input) {
    const img = document.getElementById('editPhotoPreviewImg');
    const init = document.getElementById('editInitialsPreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            img.src = e.target.result;
            img.style.display = 'block';
            init.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
