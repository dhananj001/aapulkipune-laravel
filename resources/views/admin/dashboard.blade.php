@extends('admin.layout')
@section('title', 'Overview')

@push('styles')
<style>
    .overview-grid {
        display: grid;
        grid-template-columns: 1fr 384px;
        gap: 24px;
        align-items: start;
    }
    .kpi-strip {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-card);
        margin-bottom: 16px;
    }
    .kpi-cell {
        padding: 18px 20px;
        border-right: 1px solid var(--rule);
    }
    .kpi-cell:last-child { border-right: none; }
    .kpi-label { font-size: 13px; color: var(--muted); font-weight: 500; }
    .kpi-val { font-size: 24px; font-weight: 600; margin: 4px 0 2px; font-variant-numeric: tabular-nums; }
    .kpi-sub { font-size: 12px; color: var(--muted); }

    .rail-heading {
        font-size: 15px;
        font-weight: 600;
        margin-bottom: 8px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .rail-list { list-style: none; }
    .rail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid var(--rule);
    }
    .rail-row:last-child { border-bottom: none; }
    .rail-row strong { font-size: 13px; font-weight: 500; display: block; }
    .rail-row span { font-size: 12px; color: var(--muted); }

    @media (max-width: 1080px) {
        .overview-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 640px) {
        .kpi-strip { grid-template-columns: repeat(2, 1fr); }
        .kpi-cell { border-bottom: 1px solid var(--rule); }
    }
</style>
@endpush

@section('content')
<div class="page-head">
    <div>
        <h1>Overview</h1>
        <p>
            @if ($counts['unread_inquiries'] > 0)
                {{ $counts['unread_inquiries'] }} unread {{ \Illuminate\Support\Str::plural('inquiry', $counts['unread_inquiries']) }} waiting for review.
            @else
                All inquiries are reviewed. Live website is serving {{ $counts['programs'] }} programs and {{ $counts['gallery'] }} gallery photos.
            @endif
        </p>
    </div>
    <div style="display:flex; gap:8px;">
        <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline">Upload photo</a>
        <a href="{{ route('admin.settings.edit') }}" class="btn btn-primary">Edit site settings</a>
    </div>
</div>

<div class="overview-grid">
    <!-- Main Column -->
    <div>
        <div class="kpi-strip">
            <div class="kpi-cell">
                <div class="kpi-label">Programs</div>
                <div class="kpi-val">{{ $counts['programs'] }}</div>
                <div class="kpi-sub">Active work areas</div>
            </div>
            <div class="kpi-cell">
                <div class="kpi-label">Campaigns</div>
                <div class="kpi-val">{{ $counts['campaigns'] }}</div>
                <div class="kpi-sub">Relief reports</div>
            </div>
            <div class="kpi-cell">
                <div class="kpi-label">Trustees</div>
                <div class="kpi-val">{{ $counts['trustees'] }}</div>
                <div class="kpi-sub">Board &amp; pillars</div>
            </div>
            <div class="kpi-cell">
                <div class="kpi-label">Gallery</div>
                <div class="kpi-val">{{ $counts['gallery'] }}</div>
                <div class="kpi-sub">Published photos</div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2>Live homepage sections</h2>
                <a href="{{ route('home') }}" target="_blank" class="btn btn-outline btn-sm">Preview ↗</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Section</th>
                            <th>Current records</th>
                            <th class="num">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Hero, Bank &amp; Contact Settings</strong></td>
                            <td>Global configuration &amp; UPI QR</td>
                            <td class="num"><a href="{{ route('admin.settings.edit') }}" class="btn btn-outline btn-sm">Edit</a></td>
                        </tr>
                        <tr>
                            <td><strong>About Showcase Slides</strong></td>
                            <td class="tnum">{{ $counts['slides'] }} slides</td>
                            <td class="num"><a href="{{ route('admin.slides.index') }}" class="btn btn-outline btn-sm">Manage</a></td>
                        </tr>
                        <tr>
                            <td><strong>Programs (कार्यक्षेत्र)</strong></td>
                            <td class="tnum">{{ $counts['programs'] }} programs</td>
                            <td class="num"><a href="{{ route('admin.programs.index') }}" class="btn btn-outline btn-sm">Manage</a></td>
                        </tr>
                        <tr>
                            <td><strong>Relief Campaigns (पूर मदत कार्य)</strong></td>
                            <td class="tnum">{{ $counts['campaigns'] }} campaigns</td>
                            <td class="num"><a href="{{ route('admin.campaigns.index') }}" class="btn btn-outline btn-sm">Manage</a></td>
                        </tr>
                        <tr>
                            <td><strong>Trustees &amp; Pillars</strong></td>
                            <td class="tnum">{{ $counts['trustees'] }} members</td>
                            <td class="num"><a href="{{ route('admin.trustees.index') }}" class="btn btn-outline btn-sm">Manage</a></td>
                        </tr>
                        <tr>
                            <td><strong>Photo Gallery</strong></td>
                            <td class="tnum">{{ $counts['gallery'] }} photos</td>
                            <td class="num"><a href="{{ route('admin.gallery.index') }}" class="btn btn-outline btn-sm">Manage</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Side Rail -->
    <aside>
        <div class="rail-heading">
            <span>Recent inquiries</span>
            @if ($counts['unread_inquiries'] > 0)
                <span class="pill pill-accent tnum">{{ $counts['unread_inquiries'] }} new</span>
            @endif
        </div>
        <div class="card" style="padding: 12px 18px;">
            @if ($recentInquiries->isEmpty())
                <p style="color:var(--muted); font-size:13px; padding:12px 0;">No inquiries or donation receipt requests yet.</p>
            @else
                <ul class="rail-list">
                    @foreach ($recentInquiries as $inq)
                        <li class="rail-row">
                            <div style="min-width:0;">
                                <strong>{{ $inq->name }}</strong>
                                <span>{{ $inq->type === 'donation_receipt' ? 'Donation receipt' : 'Contact' }} · {{ $inq->phone }}</span>
                            </div>
                            <div style="text-align:right; flex-shrink:0;">
                                @if (!$inq->is_read)
                                    <span class="pill pill-accent">New</span>
                                @else
                                    <span class="pill pill-neutral">Read</span>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
            <div style="padding-top:12px; border-top:1px solid var(--rule); margin-top:6px;">
                <a href="{{ route('admin.inquiries.index') }}" class="btn btn-outline btn-sm" style="width:100%;">View all inquiries</a>
            </div>
        </div>
    </aside>
</div>
@endsection
