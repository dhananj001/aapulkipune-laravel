@extends('admin.layout')
@section('title', 'Relief Campaigns')

@section('content')
<div class="page-head">
    <div>
        <h1>Relief Campaigns</h1>
        <p>Publish ground reports in Marathi and English and feature the active campaign on the homepage.</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="document.getElementById('addCampaignPanel').classList.toggle('open')">+ Add campaign</button>
</div>

<div class="card add-panel {{ $errors->any() ? 'open' : '' }}" id="addCampaignPanel">
    <div class="card-header">
        <h2>Add relief campaign</h2>
        <button type="button" class="btn btn-outline btn-sm" onclick="document.getElementById('addCampaignPanel').classList.remove('open')">Close</button>
    </div>
    <form action="{{ route('admin.campaigns.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
            <div class="field"><label>Badge (Marathi) *</label><input type="text" name="badge_mr" value="थेट ग्राउंड रिपोर्ट" required></div>
            <div class="field"><label>Badge (English)</label><input type="text" name="badge_en" value="Ground Report"></div>
            <div class="field"><label>Location Label (Marathi)</label><input type="text" name="date_label_mr" placeholder="उदा. चिपळूण पूर मदत अभियान"></div>
            <div class="field"><label>Location Label (English)</label><input type="text" name="date_label_en" placeholder="e.g. Chiplun Flood Relief Drive"></div>
            <div class="field"><label>Title (Marathi) *</label><input type="text" name="title_mr" required></div>
            <div class="field"><label>Title (English)</label><input type="text" name="title_en"></div>
        </div>
        <div class="form-grid">
            <div class="field"><label>Story (Marathi) *</label><textarea name="content_mr" rows="4" required></textarea></div>
            <div class="field"><label>Story (English)</label><textarea name="content_en" rows="4"></textarea></div>
        </div>
        <div class="form-grid">
            <div class="field"><label>Stat 1 Value</label><input type="text" name="stat1_val" placeholder="५०+"></div>
            <div class="field"><label>Stat 1 Label</label><input type="text" name="stat1_lbl" placeholder="कुटुंबांना मदत"></div>
            <div class="field"><label>Stat 2 Value</label><input type="text" name="stat2_val" placeholder="१००%"></div>
            <div class="field"><label>Stat 2 Label</label><input type="text" name="stat2_lbl" placeholder="थेट वाटप"></div>
            <div class="field"><label>Stat 3 Value</label><input type="text" name="stat3_val"></div>
            <div class="field"><label>Stat 3 Label</label><input type="text" name="stat3_lbl"></div>
        </div>
        <div class="field"><label>Campaign Photo *</label><input type="file" name="image" accept="image/*" required></div>
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <label style="display:inline-flex; align-items:center; gap:6px; font-size:13px;">
                <input type="checkbox" name="is_featured" value="1" checked> Feature on homepage
            </label>
            <button type="submit" class="btn btn-primary">Publish campaign</button>
        </div>
    </form>
</div>

<div class="card" style="padding: 8px 20px;">
    <div class="table-wrap">
        <table class="mobile-cards">
            <thead><tr><th>Photo</th><th>Campaign (MR / EN)</th><th>Status</th><th class="num">Actions</th></tr></thead>
            <tbody>
                @forelse ($campaigns as $c)
                    <tr>
                        <td><img src="{{ $c->image_url }}" class="thumb" alt=""></td>
                        <td>
                            <strong>{{ $c->rawT('title', 'mr') }}</strong><br>
                            <span style="font-size:12px; color:var(--muted);">{{ $c->rawT('title', 'en') ?: '-' }}</span>
                        </td>
                        <td>
                            @if ($c->is_featured)
                                <span class="pill pill-positive">Featured</span>
                            @else
                                <span class="pill pill-neutral">Archived</span>
                            @endif
                        </td>
                        <td class="num">
                            <div style="display:inline-flex; gap:6px;">
                                @if (!$c->is_featured)
                                    <form action="{{ route('admin.campaigns.feature', $c) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-outline btn-sm">Set featured</button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.campaigns.destroy', $c) }}" method="POST" onsubmit="return confirm('Delete?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger-ghost btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" style="color:var(--muted); padding:20px 12px;">No campaigns added yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
