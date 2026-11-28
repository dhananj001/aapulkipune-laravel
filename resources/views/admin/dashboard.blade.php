@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')
<div class="form-grid" style="margin-bottom: 1.5rem;">
    <div class="card">
        <div style="color:var(--muted); font-size:0.9rem;">Programs</div>
        <div style="font-size:2rem; font-weight:700;">{{ $counts['programs'] }}</div>
    </div>
    <div class="card">
        <div style="color:var(--muted); font-size:0.9rem;">Relief Campaigns</div>
        <div style="font-size:2rem; font-weight:700;">{{ $counts['campaigns'] }}</div>
    </div>
    <div class="card">
        <div style="color:var(--muted); font-size:0.9rem;">Trustees & Pillars</div>
        <div style="font-size:2rem; font-weight:700;">{{ $counts['trustees'] }}</div>
    </div>
    <div class="card">
        <div style="color:var(--muted); font-size:0.9rem;">Gallery Photos</div>
        <div style="font-size:2rem; font-weight:700;">{{ $counts['gallery'] }}</div>
    </div>
    <div class="card">
        <div style="color:var(--muted); font-size:0.9rem;">Unread Inquiries</div>
        <div style="font-size:2rem; font-weight:700; color:var(--accent);">{{ $counts['unread_inquiries'] }}</div>
    </div>
</div>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
        <h3>Recent Inquiries & Donation Receipt Requests</h3>
        <a href="{{ route('admin.inquiries.index') }}" class="btn btn-outline btn-sm">View All</a>
    </div>
    @if ($recentInquiries->isEmpty())
        <p style="color:var(--muted);">No inquiries yet.</p>
    @else
        <table>
            <thead>
                <tr><th>Name</th><th>Phone</th><th>Type</th><th>Message</th><th>Date</th></tr>
            </thead>
            <tbody>
                @foreach ($recentInquiries as $inq)
                    <tr>
                        <td><strong>{{ $inq->name }}</strong></td>
                        <td>{{ $inq->phone }}</td>
                        <td>{{ $inq->type === 'donation_receipt' ? 'Donation Receipt' : 'Contact' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($inq->message, 60) }}</td>
                        <td>{{ $inq->created_at->format('d M Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection

