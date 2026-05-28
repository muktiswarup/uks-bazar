@extends('admin.layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0 fw-bold">Vendor Payout Claims</h5>
                    <p class="text-muted small mb-0">Manage withdrawal requests from shop owners</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.vendor-payouts.index') }}" class="btn btn-sm btn-outline-secondary {{ !request('status') ? 'active' : '' }}">All</a>
                    <a href="{{ route('admin.vendor-payouts.index', ['status' => 'pending']) }}" class="btn btn-sm btn-outline-warning {{ request('status') == 'pending' ? 'active' : '' }}">Pending</a>
                    <a href="{{ route('admin.vendor-payouts.index', ['status' => 'paid']) }}" class="btn btn-sm btn-outline-success {{ request('status') == 'paid' ? 'active' : '' }}">Paid</a>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="fa fa-exclamation-circle me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Vendor Details</th>
                                <th>Bank Details</th>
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
                                        <div class="fw-bold text-primary">{{ $payout->vendor->shop }}</div>
                                        <div class="small text-dark">{{ $payout->vendor->name }}</div>
                                        <div class="small text-muted">{{ $payout->vendor->contact }}</div>
                                    </td>
                                    <td>
                                        <div class="small fw-medium">Bank: {{ $payout->vendor->bank ?? 'N/A' }}</div>
                                        <div class="small text-muted">IFSC: {{ $payout->vendor->ifsc ?? 'N/A' }}</div>
                                    </td>
                                    <td><span class="fw-bold text-dark" style="font-size: 1.1rem;">₹{{ number_format($payout->amount, 2) }}</span></td>
                                    <td>
                                        <div class="small text-dark">{{ $payout->created_at->format('d M Y') }}</div>
                                        <div class="small text-muted">{{ $payout->created_at->format('h:i A') }}</div>
                                    </td>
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
                                            <button type="button" class="btn btn-indigo btn-sm px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#processPayout{{ $payout->id }}">
                                                Process
                                            </button>

                                            <!-- Modal -->
                                            <div class="modal fade" id="processPayout{{ $payout->id }}" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content border-0 shadow">
                                                        <form action="{{ route('admin.vendor-payouts.process', $payout->id) }}" method="POST">
                                                            @csrf
                                                            <div class="modal-header bg-indigo text-white">
                                                                <h5 class="modal-title">Process Vendor Withdrawal</h5>
                                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body p-4">
                                                                <div class="alert alert-light border mb-4">
                                                                    <div class="row">
                                                                        <div class="col-6">
                                                                            <small class="text-muted d-block">Amount</small>
                                                                            <span class="fw-bold">₹{{ number_format($payout->amount, 2) }}</span>
                                                                        </div>
                                                                        <div class="col-6 text-end">
                                                                            <small class="text-muted d-block">Vendor</small>
                                                                            <span class="fw-bold text-indigo">{{ $payout->vendor->shop }}</span>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label class="form-label fw-bold">Action</label>
                                                                    <select name="status" class="form-select border-2" required>
                                                                        <option value="paid">Approve & Mark as Paid</option>
                                                                        <option value="rejected">Reject Claim (Refund Wallet)</option>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label fw-bold">Transaction/Reference No.</label>
                                                                    <input type="text" name="reference_no" class="form-control border-2" placeholder="e.g. UTR123456789">
                                                                    <div class="form-text">Required if marking as Paid</div>
                                                                </div>
                                                                <div class="mb-0">
                                                                    <label class="form-label fw-bold">Description / Rejection Reason</label>
                                                                    <textarea name="description" class="form-control border-2" rows="2" placeholder="Note for the vendor..."></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer bg-light">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-indigo px-4">Save Changes</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <div class="small">
                                                @if($payout->status == 'paid')
                                                    <div class="text-muted">Ref: <span class="fw-bold text-dark">{{ $payout->reference_no ?? 'N/A' }}</span></div>
                                                @else
                                                    <div class="text-muted">Reason: <span class="text-danger">{{ $payout->description ?? 'N/A' }}</span></div>
                                                @endif
                                                <div class="text-muted">{{ $payout->updated_at->format('d/m/Y') }}</div>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-muted mb-2"><i class="fa fa-folder-open fa-3x"></i></div>
                                        <div>No payout requests found.</div>
                                    </td>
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

<style>
    .bg-indigo { background-color: #4e73df !important; }
    .text-indigo { color: #4e73df !important; }
    .btn-indigo { background-color: #4e73df; color: white; border: none; }
    .btn-indigo:hover { background-color: #2e59d9; color: white; }
</style>
@endsection
