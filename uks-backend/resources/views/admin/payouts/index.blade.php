@extends('admin.layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Driver Payout Claims</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.payouts.index') }}" class="btn btn-sm btn-outline-secondary {{ !request('status') ? 'active' : '' }}">All</a>
                    <a href="{{ route('admin.payouts.index', ['status' => 'pending']) }}" class="btn btn-sm btn-outline-warning {{ request('status') == 'pending' ? 'active' : '' }}">Pending</a>
                    <a href="{{ route('admin.payouts.index', ['status' => 'paid']) }}" class="btn btn-sm btn-outline-success {{ request('status') == 'paid' ? 'active' : '' }}">Paid</a>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Driver Details</th>
                                <th>Amount</th>
                                <th>Claim Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payouts as $payout)
                                <tr>
                                    <td>#{{ $payout->id }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $payout->driver->name }}</div>
                                        <div class="small text-muted">{{ $payout->driver->contact }}</div>
                                    </td>
                                    <td><span class="fw-bold text-dark">₹{{ number_format($payout->amount, 2) }}</span></td>
                                    <td>{{ $payout->created_at->format('d M Y, h:i A') }}</td>
                                    <td>
                                        <span class="badge rounded-pill px-3 py-2 
                                            @if($payout->status == 'pending') bg-warning text-dark 
                                            @elseif($payout->status == 'paid') bg-success 
                                            @else bg-danger @endif">
                                            {{ strtoupper($payout->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($payout->status == 'pending')
                                            <button type="button" class="btn btn-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#processPayout{{ $payout->id }}">
                                                Process
                                            </button>

                                            <!-- Modal -->
                                            <div class="modal fade" id="processPayout{{ $payout->id }}" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <form action="{{ route('admin.payouts.process', $payout->id) }}" method="POST">
                                                            @csrf
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Process Payout Request</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Action</label>
                                                                    <select name="status" class="form-select" required>
                                                                        <option value="paid">Mark as Paid</option>
                                                                        <option value="rejected">Reject Claim</option>
                                                                    </select>
                                                                </div>
                                                                <div id="referenceDiv" class="mb-3">
                                                                    <label class="form-label">Transaction Reference (UTR/Reference No.)</label>
                                                                    <input type="text" name="reference_no" class="form-control" placeholder="Enter transaction ID">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label">Internal Note</label>
                                                                    <textarea name="description" class="form-control" rows="2" placeholder="Optional description"></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                <button type="submit" class="btn btn-success">Update Payout</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <div class="small">
                                                <div class="fw-bold">Ref: {{ $payout->reference_no ?? 'N/A' }}</div>
                                                <div class="text-muted">{{ $payout->updated_at->format('d/m/Y') }}</div>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">No payout requests found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $payouts->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
