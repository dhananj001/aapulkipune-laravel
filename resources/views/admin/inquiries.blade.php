@extends('admin.layout')
@section('title', 'Inquiries & Donation Receipts')

@section('content')
<div class="card">
    <h3 style="margin-bottom:1rem;">Submitted Messages</h3>
    @if ($inquiries->isEmpty())
        <p style="color:var(--muted);">No inquiries received yet.</p>
    @else
        <table>
            <thead>
                <tr><th>Name</th><th>Phone / Email</th><th>Type</th><th>Ref / Amount</th><th>Message</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @foreach ($inquiries as $inq)
                    <tr>
                        <td><strong>{{ $inq->name }}</strong><br><small>{{ $inq->created_at->format('d M Y H:i') }}</small></td>
                        <td>{{ $inq->phone }}<br><small>{{ $inq->email }}</small></td>
                        <td>{{ $inq->type === 'donation_receipt' ? 'Donation Receipt' : 'Contact' }}</td>
                        <td>{{ $inq->transaction_id ?? $inq->amount ?? '—' }}</td>
                        <td>{{ $inq->message }}</td>
                        <td>{!! $inq->is_read ? '<span style="color:#27AE60;">Read</span>' : '<strong style="color:#D35400;">New</strong>' !!}</td>
                        <td style="display:flex; gap:0.4rem;">
                            @if (!$inq->is_read)
                                <form action="{{ route('admin.inquiries.read', $inq) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-outline btn-sm">Mark Read</button>
                                </form>
                            @endif
                            <form action="{{ route('admin.inquiries.destroy', $inq) }}" method="POST" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection

