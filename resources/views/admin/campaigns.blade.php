@extends('admin.layout')
@section('title', 'Relief Campaigns')

@section('content')
<div class="card">
    <h3 style="margin-bottom:1rem;">Add New Relief Campaign / Case Study</h3>
    <form action="{{ route('admin.campaigns.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
            <div class="field"><label>Badge *</label><input type="text" name="badge" value="थेट ग्राउंड रिपोर्ट" required></div>
            <div class="field"><label>Date / Location Label</label><input type="text" name="date_label" placeholder="उदा. चिपळूण पूर मदत अभियान"></div>
            <div class="field"><label>Title *</label><input type="text" name="title" required></div>
        </div>
        <div class="field"><label>Story / Content *</label><textarea name="content" rows="4" required></textarea></div>
        <div class="form-grid">
            <div class="field"><label>Stat 1 Value</label><input type="text" name="stat1_val" placeholder="५०+"></div>
            <div class="field"><label>Stat 1 Label</label><input type="text" name="stat1_lbl" placeholder="कुटुंबांना मदत"></div>
            <div class="field"><label>Stat 2 Value</label><input type="text" name="stat2_val" placeholder="१००%"></div>
            <div class="field"><label>Stat 2 Label</label><input type="text" name="stat2_lbl" placeholder="थेट वाटप"></div>
            <div class="field"><label>Stat 3 Value</label><input type="text" name="stat3_val"></div>
            <div class="field"><label>Stat 3 Label</label><input type="text" name="stat3_lbl"></div>
        </div>
        <div class="field"><label>Image *</label><input type="file" name="image" accept="image/*" required></div>
        <label style="display:block; margin-bottom:1rem;"><input type="checkbox" name="is_featured" value="1" checked> Feature on Homepage</label>
        <button type="submit" class="btn btn-primary">Add Campaign</button>
    </form>
</div>

<div class="card">
    <h3 style="margin-bottom:1rem;">All Campaigns</h3>
    <table>
        <thead><tr><th>Image</th><th>Title</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            @foreach ($campaigns as $c)
                <tr>
                    <td><img src="{{ $c->image_url }}" class="thumb" alt=""></td>
                    <td><strong>{{ $c->title }}</strong><br><small>{{ $c->date_label }}</small></td>
                    <td>{!! $c->is_featured ? '<strong style="color:#27AE60;">Featured</strong>' : 'Archived' !!}</td>
                    <td style="display:flex; gap:0.5rem;">
                        @if (!$c->is_featured)
                            <form action="{{ route('admin.campaigns.feature', $c) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="btn btn-outline btn-sm">Set Featured</button>
                            </form>
                        @endif
                        <form action="{{ route('admin.campaigns.destroy', $c) }}" method="POST" onsubmit="return confirm('Delete?')">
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

