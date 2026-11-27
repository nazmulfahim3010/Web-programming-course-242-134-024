<div class="table-responsive">
    <table class="table table-kc table-hover align-middle bg-white">
        <thead><tr><th>Buyer</th><th>Product</th><th>Quantity</th><th>Message</th><th>Status</th><th style="min-width:230px">Action</th></tr></thead>
        <tbody>
        @forelse($requests as $r)
            <tr>
                <td>{{ $r->buyer->name }}@if($r->buyer->business_name)<div class="small text-muted">{{ $r->buyer->business_name }}</div>@endif
                    <div class="small text-muted">{{ $r->buyer->district }}</div></td>
                <td><a class="text-decoration-none" href="{{ route('listings.show', $r->listing) }}">{{ $r->listing->title }}</a></td>
                <td>{{ rtrim(rtrim($r->requested_quantity, '0'), '.') }} {{ $r->listing->unit }}</td>
                <td class="small">{{ $r->buyer_message ?: '—' }}</td>
                <td><span class="badge bg-{{ $r->badgeClass() }}">{{ ucfirst($r->status) }}</span></td>
                <td>
                    @if($r->status === 'pending')
                        <form method="POST" action="{{ route('farmer.requests.update', $r) }}" class="d-flex flex-column gap-1" data-once>
                            @csrf @method('PATCH')
                            <input name="farmer_response" class="form-control form-control-sm" placeholder="Optional response" maxlength="1000">
                            <div class="d-flex gap-1">
                                <button class="btn btn-sm btn-success" type="submit" name="status" value="accepted">Accept</button>
                                <button class="btn btn-sm btn-outline-danger" type="submit" name="status" value="rejected">Reject</button>
                            </div>
                        </form>
                    @elseif($r->status === 'accepted')
                        <form method="POST" action="{{ route('farmer.requests.update', $r) }}" data-confirm="Mark this deal as completed?">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-primary" type="submit" name="status" value="completed">Mark completed</button>
                        </form>
                    @else
                        <span class="text-muted small">{{ $r->farmer_response ?: '—' }}</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No requests to show.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
