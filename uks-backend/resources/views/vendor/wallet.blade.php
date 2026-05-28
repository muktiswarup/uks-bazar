@extends('vendor.layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between mb-4">
            <h4 class="mb-sm-0">Your Wallet</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('vendor.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Wallet</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Wallet Balance Card -->
    <div class="col-xl-4 col-md-6">
        <div class="card bg-primary text-white premium-wallet-card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="fw-medium text-white-50 mb-1">Available Balance</p>
                        <h2 class="text-white fw-bold">₹{{ number_format($vendor->wallet_balance, 2) }}</h2>
                    </div>
                    <div class="avatar-sm">
                        <span class="avatar-title bg-white bg-opacity-25 rounded-circle fs-3 text-white">
                            <i class="fa fa-wallet"></i>
                        </span>
                    </div>
                </div>
                <div class="mt-4">
                    <button data-bs-toggle="modal" data-bs-target="#claimMoneyModal" class="btn btn-light w-100 fw-bold">
                        <i class="fa fa-hand-holding-usd me-1"></i> CLAIM EARNINGS
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="col-xl-4 col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium mb-1">Total Earned (Base Amt)</p>
                        <h4 class="mb-0">₹{{ number_format($totalEarned, 2) }}</h4>
                    </div>
                    <div class="flex-shrink-0 avatar-sm">
                        <span class="avatar-title bg-success-subtle rounded-circle fs-3 text-success">
                            <i class="fa fa-chart-line"></i>
                        </span>
                    </div>
                </div>
                <p class="text-muted small mt-2 mb-0">Total amount from sales (excluding profit).</p>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-12">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium mb-1">Total Withdrawn</p>
                        <h4 class="mb-0">₹{{ number_format($totalWithdrawn, 2) }}</h4>
                    </div>
                    <div class="flex-shrink-0 avatar-sm">
                        <span class="avatar-title bg-info-subtle rounded-circle fs-3 text-info">
                            <i class="fa fa-money-check-alt"></i>
                        </span>
                    </div>
                </div>
                <p class="text-muted small mt-2 mb-0">Earnings transferred to your bank account.</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Transactions</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Date & Time</th>
                                <th>Description</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $trx)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-medium">{{ $trx->created_at->format('d M, Y') }}</div>
                                        <div class="text-muted small">{{ $trx->created_at->format('h:i A') }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-bold">{{ $trx->description }}</div>
                                        <div class="text-muted small">Ref: {{ $trx->id }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $trx->category == 'earning' ? 'success' : 'info' }}-subtle text-{{ $trx->category == 'earning' ? 'success' : 'info' }} text-uppercase">
                                            {{ $trx->category }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill bg-{{ $trx->status == 'completed' || $trx->status == 'paid' ? 'success' : ($trx->status == 'pending' ? 'warning' : 'danger') }}">
                                            {{ strtoupper($trx->status) }}
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <span class="fw-bold fs-5 {{ $trx->type == 'credit' ? 'text-success' : 'text-danger' }}">
                                            {{ $trx->type == 'credit' ? '+' : '-' }}₹{{ number_format($trx->amount, 2) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">No transactions found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($transactions->hasPages())
                <div class="card-footer bg-transparent border-top">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Claim Money Modal -->
<div class="modal fade" id="claimMoneyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white">Withdraw Funds</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('vendor.wallet.claim') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-info border-0 mb-4">
                        <i class="fa fa-info-circle me-2"></i>
                        Minimum withdrawal amount: <strong>₹500.00</strong>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Amount to Withdraw</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light border-end-0">₹</span>
                            <input type="number" name="amount" step="1" min="500" max="{{ $vendor->wallet_balance }}" class="form-control bg-light border-start-0 fw-bold" placeholder="500" required>
                        </div>
                        <div class="form-text mt-2">Available: ₹{{ number_format($vendor->wallet_balance, 2) }}</div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">SUBMIT WITHDRAWAL REQUEST</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
    .premium-wallet-card {
        background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%) !important;
        border: none;
        box-shadow: 0 10px 20px rgba(79, 70, 229, 0.2);
    }
    .avatar-title {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
    }
    .avatar-sm { height: 3rem; width: 3rem; }
    .bg-success-subtle { background-color: rgba(34, 197, 94, 0.1) !important; }
    .bg-info-subtle { background-color: rgba(59, 130, 246, 0.1) !important; }
</style>
@endpush
@endsection
