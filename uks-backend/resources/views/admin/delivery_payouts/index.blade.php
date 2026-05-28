@extends('admin.layouts.app')

@section('content')
<div class="app-content-wrapper pt-13 pb-13">
    <div class="container">
        <!-- breadcrumb Start -->
        <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
            <div>
                <h2 class="fw-semibold fs-7">{{ ucfirst($type) }} Delivery Partner Payout</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">{{ ucfirst($type) }} Payout Configuration</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="page-content">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="pure-card rounded-custom card-bg shadow-custom">
                        <div class="pure-card-header bg-primary py-4">
                            <h3 class="pure-card-title text-white d-flex align-items-center gap-2 m-0">
                                <i class="fa fa-money-bill-transfer"></i> {{ ucfirst($type) }} Payout Configuration
                            </h3>
                        </div>

                        <div class="pure-card-body p-5">
                            <p class="text-muted mb-5">Configure the base earnings and additional mileage compensation for all {{ $type }} delivery partners.</p>

                            <form action="{{ route('delivery-payout.update', $type) }}" method="POST">
                                @csrf
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label fw-bold small text-uppercase">Base Distance (KM)</label>
                                            <div class="input-group">
                                                <input type="number" step="0.01" name="base_distance_km" 
                                                    value="{{ old('base_distance_km', $payout->base_distance_km ?? '') }}" 
                                                    class="form-control form-control-lg border-primary-subtle" 
                                                    placeholder="e.g., 3.0" required>
                                                <span class="input-group-text bg-primary-subtle border-primary-subtle text-primary fw-bold">KM</span>
                                            </div>
                                            <small class="text-muted">Distance covered under the base payout.</small>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label fw-bold small text-uppercase">Base Payout (₹)</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-primary-subtle border-primary-subtle text-primary fw-bold">₹</span>
                                                <input type="number" step="0.01" name="base_payout" 
                                                    value="{{ old('base_payout', $payout->base_payout ?? '') }}" 
                                                    class="form-control form-control-lg border-primary-subtle" 
                                                    placeholder="e.g., 20.0" required>
                                            </div>
                                            <small class="text-muted">Fixed amount paid for the base distance.</small>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label fw-bold small text-uppercase">Extra KM Charge (₹/KM)</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-primary-subtle border-primary-subtle text-primary fw-bold">₹</span>
                                                <input type="number" step="0.01" name="per_km_extra" 
                                                    value="{{ old('per_km_extra', $payout->per_km_extra ?? '') }}" 
                                                    class="form-control form-control-lg border-primary-subtle" 
                                                    placeholder="e.g., 5.0" required>
                                            </div>
                                            <small class="text-muted">Additional payout for every KM above base distance.</small>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label fw-bold small text-uppercase">System Status</label>
                                            <select name="status" class="form-select form-select-lg border-primary-subtle">
                                                <option value="1" {{ (old('status', $payout->status ?? '') == 1) ? 'selected' : '' }}>Active (Calculate Payouts)</option>
                                                <option value="0" {{ (old('status', $payout->status ?? '') == 0) ? 'selected' : '' }}>Inactive (Manual/Zero Payout)</option>
                                            </select>
                                            <small class="text-muted">Enable or disable automatic payout calculation.</small>
                                        </div>
                                    </div>

                                    <div class="col-12 mt-5">
                                        <hr class="mb-5">
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary btn-lg py-3 fw-bold">
                                                <i class="fa fa-save me-2"></i> Update Configuration
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    @if($payout)
                    <div class="mt-4 text-center small text-muted">
                        Last Updated: {{ $payout->updated_at->diffForHumans() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
