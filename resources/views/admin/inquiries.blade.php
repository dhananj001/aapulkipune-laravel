@extends('admin.layout')
@section('title', 'Inquiries & Donation Receipts')

@push('styles')
<style>
    .filter-cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 8px;
        margin-bottom: 16px;
    }
    .filter-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-card);
        padding: 10px 14px;
        cursor: pointer;
        text-align: left;
        font-family: inherit;
        transition: 0.12s ease;
    }
    .filter-card:hover { background: var(--raised); }
    .filter-card.active {
        border: 1.5px solid var(--accent);
        background: var(--accent-soft);
    }
    .filter-card span { display: block; font-size: 13px; color: var(--muted); }
    .filter-card strong { display: block; font-size: 16px; font-weight: 600; color: var(--text); font-variant-numeric: tabular-nums; }
    .filter-card.active span { color: var(--accent-ink); }
    @media (max-width: 680px) {
        .filter-cards { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endpush

@section('content')
@php
    $totalCount = $inquiries->count();
    $unreadCount = $inquiries->where('is_read', false)->count();
    $contactCount = $inquiries->where('type', 'contact')->count();
    $receiptCount = $inquiries->where('type', 'donation_receipt')->count();
@endphp

<div class="page-head">
    <div>
        <h1>Inquiries &amp; Receipts</h1>
        <p>Messages submitted from the website contact and donation receipt request form.</p>
    </div>
</div>

<div class="filter-cards">
    <button type="button" class="filter-card active" onclick="filterInquiries('all', this)">
        <span>All messages</span>
        <strong>{{ $totalCount }}</strong>
    </button>
    <button type="button" class="filter-card" onclick="filterInquiries('unread', this)">
        <span>Unread</span>
        <strong>{{ $unreadCount }}</strong>
    </button>
    <button type="button" class="filter-card" onclick="filterInquiries('contact', this)">
        <span>General contact</span>
        <strong>{{ $contactCount }}</strong>
    </button>
    <button type="button" class="filter-card" onclick="filterInquiries('donation_receipt', this)">
        <span>Donation receipts</span>
        <strong>{{ $receiptCount }}</strong>
    </button>
</div>

<div class="card" style="padding: 8px 20px;">
    @if ($inquiries->isEmpty())
        <p style="color:var(--muted); padding:24px 0;">No inquiries received yet.</p>
    @else
        <div class="table-wrap">
            <table class="mobile-cards">
                <thead>
                    <tr>
                        <th>Sender</th>
                        <th>Contact</th>
                        <th>Type</th>
                        <th>Ref / Amount</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th class="num">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($inquiries as $inq)
                        <tr class="inq-row" data-type="{{ $inq->type }}" data-unread="{{ $inq->is_read ? '0' : '1' }}">
                            <td>
                                <strong>{{ $inq->name }}</strong><br>
                                <span style="font-size:12px; color:var(--muted);">{{ $inq->created_at->format('d M Y, H:i') }}</span>
                            </td>
                            <td>
                                {{ $inq->phone }}<br>
                                <span style="font-size:12px; color:var(--muted);">{{ $inq->email ?: '-' }}</span>
                            </td>
                            <td>
                                @if ($inq->type === 'donation_receipt')
                                    <span class="pill pill-warning">Donation receipt</span>
                                @else
                                    <span class="pill pill-neutral">Contact</span>
                                @endif
                            </td>
                            <td>{{ $inq->transaction_id ?: ($inq->amount ?: '-') }}</td>
                            <td style="max-width:260px;">{{ $inq->message ?: '-' }}</td>
                            <td>
                                @if ($inq->is_read)
                                    <span class="pill pill-positive">Read</span>
                                @else
                                    <span class="pill pill-accent">Unread</span>
                                @endif
                            </td>
                            <td class="num">
                                <div style="display:inline-flex; gap:6px;">
                                    @if (!$inq->is_read)
                                        <form action="{{ route('admin.inquiries.read', $inq) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-outline btn-sm">Mark read</button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.inquiries.destroy', $inq) }}" method="POST" onsubmit="return confirm('Delete this inquiry?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger-ghost btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<script>
function filterInquiries(filter, btn) {
    document.querySelectorAll('.filter-card').forEach(c => c.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.inq-row').forEach(row => {
        if (filter === 'all') row.style.display = '';
        else if (filter === 'unread') row.style.display = row.dataset.unread === '1' ? '' : 'none';
        else row.style.display = row.dataset.type === filter ? '' : 'none';
    });
}
</script>
@endsection
