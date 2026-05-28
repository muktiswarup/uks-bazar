@extends('driver.layouts.app')

@section('content')
<div class="earnings-section py-2">
    <!-- Header -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1 tracking-tight">Earnings</h3>
        <p class="text-muted small">Overview of your financial performance.</p>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card border-0 rounded-4 premium-gradient text-white p-4 overflow-hidden position-relative">
                <div class="position-relative" style="z-index: 2;">
                    <p class="mb-1 opacity-75 small text-uppercase tracking-widest fw-bold">Total Lifetime Earnings</p>
                    <h2 class="fw-bold mb-0">₹{{ number_format($totalEarnings, 2) }}</h2>
                </div>
                <!-- Decorative circles -->
                <div style="position: absolute; top: -20px; right: -20px; width: 120px; height: 120px; background: rgba(255,255,255,0.1); border-radius: 50%; filter: blur(20px);"></div>
            </div>
        </div>
        <div class="col-6">
            <div class="card border-0 rounded-4 premium-card p-3">
                <p class="text-muted fw-bold text-uppercase tracking-widest mb-1" style="font-size: 0.6rem;">This Week</p>
                <h4 class="fw-bold mb-0 text-primary">₹{{ number_format($weekEarnings, 2) }}</h4>
            </div>
        </div>
        <div class="col-6">
            <div class="card border-0 rounded-4 premium-card p-3">
                <p class="text-muted fw-bold text-uppercase tracking-widest mb-1" style="font-size: 0.6rem;">Today</p>
                <h4 class="fw-bold mb-0 text-success">₹{{ number_format($todayEarnings, 2) }}</h4>
            </div>
        </div>
    </div>

    <!-- Daily Breakdown -->
    <h6 class="fw-bold mb-3 tracking-tight">Daily Breakdown</h6>
    <div class="earnings-list">
        @forelse($dailyEarnings as $day)
            <div class="card border-0 rounded-4 premium-card mb-2">
                <div class="card-body p-3 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-light rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i class="fa fa-calendar-day text-secondary" style="font-size: 0.9rem;"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0" style="font-size: 0.85rem;">{{ \Carbon\Carbon::parse($day->date)->format('D, d M Y') }}</h6>
                            <p class="text-muted mb-0" style="font-size: 0.75rem;">{{ $day->count }} deliveries completed</p>
                        </div>
                    </div>
                    <div class="text-end">
                        <h6 class="fw-bold text-dark mb-0">₹{{ number_format($day->total, 2) }}</h6>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                <p class="text-muted mb-0 small">No earnings data available for the last 30 days.</p>
            </div>
        @endforelse
    </div>
</div>

@push('styles')
<style>
.premium-card {
    background-color: #ffffff;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
    border: 1px solid rgba(0, 0, 0, 0.04) !important;
}
.premium-gradient {
    background: linear-gradient(135deg, #fb641b 0%, #ff8c00 100%);
    box-shadow: 0 10px 25px rgba(251, 100, 27, 0.2);
}
.text-primary { color: #fb641b !important; }
.text-success { color: #16a34a !important; }
</style>
@endpush
@endsection
