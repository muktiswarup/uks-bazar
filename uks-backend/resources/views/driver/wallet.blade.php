@extends('driver.layouts.app')

@section('content')
<div class="wallet-section py-2">
    <!-- Header -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1 tracking-tight">Your Wallet</h3>
        <p class="text-muted small">Manage your earnings and request payouts.</p>
    </div>

    <!-- Wallet Balance Card -->
    <div class="card border-0 rounded-4 premium-gradient text-white mb-4 overflow-hidden position-relative">
        <div class="card-body p-4 position-relative" style="z-index: 2;">
            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <p class="mb-1 opacity-75 small text-uppercase tracking-widest fw-bold">Available Balance</p>
                    <h1 class="fw-bold mb-0" style="font-size: 2.5rem;">₹{{ number_format($driver->wallet_balance, 2) }}</h1>
                </div>
                <div class="bg-white bg-opacity-20 p-3 rounded-circle" style="backdrop-filter: blur(5px);">
                    <i class="fa fa-wallet fs-4"></i>
                </div>
            </div>
            <button data-bs-toggle="modal" data-bs-target="#claimMoneyModal" class="btn btn-white w-100 rounded-pill py-2 fw-bold shadow-sm" style="background: white; color: var(--primary-color);">
                CLAIM MONEY
            </button>
        </div>
        <!-- Decorative circles -->
        <div style="position: absolute; top: -20px; right: -20px; width: 120px; height: 120px; background: rgba(255,255,255,0.1); border-radius: 50%; filter: blur(20px);"></div>
        <div style="position: absolute; bottom: -30px; left: 10%; width: 150px; height: 150px; background: rgba(255,255,255,0.05); border-radius: 50%; filter: blur(30px);"></div>
    </div>

    <!-- Earnings Overview -->
    <div class="row g-3 mb-4">
        <div class="col-6">
            <div class="card border-0 rounded-4 premium-card p-3">
                <p class="text-muted fw-bold text-uppercase tracking-widest mb-1" style="font-size: 0.6rem;">Total Earned</p>
                <h5 class="fw-bold mb-0 text-success">₹{{ number_format($totalEarned, 2) }}</h5>
            </div>
        </div>
        <div class="col-6">
            <div class="card border-0 rounded-4 premium-card p-3">
                <p class="text-muted fw-bold text-uppercase tracking-widest mb-1" style="font-size: 0.6rem;">Withdrawn</p>
                <h5 class="fw-bold mb-0 text-dark">₹{{ number_format($totalWithdrawn, 2) }}</h5>
            </div>
        </div>
    </div>

    <!-- Transaction History -->
    <h6 class="fw-bold mb-3 tracking-tight">Recent Transactions</h6>
    <div class="transaction-list mb-5 pb-4">
        @forelse($transactions as $trx)
            <div class="card border-0 rounded-4 premium-card mb-2 overflow-hidden">
                <div class="card-body p-3 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" 
                             style="width: 40px; height: 40px; background: {{ $trx->type == 'credit' ? '#dcfce7' : '#fef2f2' }}; color: {{ $trx->type == 'credit' ? '#16a34a' : '#ef4444' }};">
                            <i class="fa {{ $trx->type == 'credit' ? 'fa-arrow-down' : 'fa-arrow-up' }}"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0" style="font-size: 0.85rem;">{{ $trx->description }}</h6>
                            <p class="text-muted mb-0" style="font-size: 0.75rem;">
                                {{ $trx->created_at->format('d M, h:i A') }} • 
                                <span class="text-uppercase fw-bold text-{{ $trx->status == 'paid' || $trx->status == 'completed' ? 'success' : ($trx->status == 'pending' ? 'warning' : 'danger') }}">
                                    {{ $trx->status }}
                                </span>
                            </p>
                        </div>
                    </div>
                    <div class="text-end">
                        <h6 class="fw-bold mb-0 {{ $trx->type == 'credit' ? 'text-success' : 'text-danger' }}">
                            {{ $trx->type == 'credit' ? '+' : '-' }}₹{{ number_format($trx->amount, 2) }}
                        </h6>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5 bg-white rounded-4 shadow-sm border border-gray-100">
                <p class="text-muted small mb-0">No transactions yet.</p>
            </div>
        @endforelse

        <div class="mt-3">
            {{ $transactions->links() }}
        </div>
    </div>

    <!-- Claim Money Modal -->
    <div class="modal fade" id="claimMoneyModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mx-3">
            <div class="modal-content border-0 rounded-4 shadow">
                <form action="{{ route('driver.wallet.claim') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4 text-center">
                        <div class="mb-4">
                            <div class="bg-primary-subtle text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fa fa-hand-holding-usd fs-3"></i>
                            </div>
                            <h5 class="fw-bold">Claim Earnings</h5>
                            <p class="text-muted small">Enter the amount you want to withdraw.<br>Minimum payout: ₹100.00</p>
                        </div>
                        <div class="mb-4">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 fs-5 fw-bold">₹</span>
                                <input type="number" name="amount" step="1" min="100" max="{{ $driver->wallet_balance }}" class="form-control border-start-0 fs-4 fw-bold p-3" placeholder="0" required>
                            </div>
                            <p class="text-start mt-2 text-muted small">Available Balance: ₹{{ number_format($driver->wallet_balance, 2) }}</p>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary py-3 rounded-3 fw-bold shadow-sm">SUBMIT CLAIM REQUEST</button>
                            <button type="button" class="btn btn-link text-muted text-decoration-none fw-bold" data-bs-dismiss="modal">CANCEL</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.premium-gradient {
    background: linear-gradient(135deg, #fb641b 0%, #ff5e62 100%);
    box-shadow: 0 10px 30px rgba(251, 100, 27, 0.2);
}
.premium-card {
    background-color: #ffffff;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
    border: 1px solid rgba(0, 0, 0, 0.04) !important;
}
.bg-primary-subtle { background-color: #fef2f2 !important; }
.text-primary { color: #fb641b !important; }
</style>
@endpush
@endsection
