@extends('admin.layouts.app')

@section('content')
<div class="app-content-wrapper py-20 pb-13">
    <div class="container">
        <!-- Header -->
        <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
            <div>
                <h2 class="fw-semibold fs-7">View Vendor</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item active">View Vendor</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="page-content">
            <div class="row gy-4">
                <!-- Left Column: Vendor Info -->
                <div class="col-xl-8">
                    <div class="pure-card rounded-4 border-0 shadow-sm overflow-hidden">
                        <!-- Card Header with Gradient Accent -->
                        <div class="pure-card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-primary-subtle text-primary rounded-3 p-2">
                                    <i class="fa fa-store fs-5"></i>
                                </div>
                                <h5 class="mb-0 fw-bold text-dark">Vendor Information</h5>
                            </div>
                            <!-- Status Badge -->
                            <span class="badge {{ $vendor->status == 1 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-3 py-2 rounded-pill">
                                <i class="fa fa-circle fs-xs me-1"></i> {{ $vendor->status == 1 ? 'Active Account' : 'Inactive' }}
                            </span>
                        </div>

                        <div class="pure-card-body p-4">
                            <!-- Section 1: Business Details -->
                            <div class="row mb-4">
                                <div class="col-12"><h6 class="text-uppercase text-muted fw-bold small mb-3 ls-1">General Details</h6></div>
                                
                                <div class="col-md-6 mb-3">
                                    <div class="detail-item p-3 rounded-3 bg-light-soft border h-100">
                                        <label class="text-muted small fw-semibold mb-1 d-block">Full Name</label>
                                        <span class="fw-bold text-dark">{{ $vendor->name }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="detail-item p-3 rounded-3 bg-light-soft border h-100">
                                        <label class="text-muted small fw-semibold mb-1 d-block">Shop Name</label>
                                        <span class="fw-bold text-dark">{{ $vendor->shop }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="detail-item p-3 rounded-3 bg-light-soft border h-100">
                                        <label class="text-muted small fw-semibold mb-1 d-block">Mobile Number</label>
                                        <span class="fw-bold text-dark"><i class="fa fa-phone-alt me-2 text-primary"></i>{{ $vendor->contact }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="detail-item p-3 rounded-3 bg-light-soft border h-100">
                                        <label class="text-muted small fw-semibold mb-1 d-block">Email Address</label>
                                        <span class="fw-bold text-dark">{{ $vendor->mail ?? 'N/A' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="detail-item p-3 rounded-3 bg-light-soft border h-100">
                                        <label class="text-muted small fw-semibold mb-1 d-block">Gender</label>
                                        <span class="fw-bold text-dark text-capitalize">{{ $vendor->gender ?? 'Not specified' }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Section 2: Financial & Statutory -->
                            <div class="row mb-4">
                                <div class="col-12"><h6 class="text-uppercase text-muted fw-bold small mb-3 ls-1">Banking & Statutory</h6></div>
                                
                                <div class="col-md-4 mb-3">
                                    <label class="text-muted small fw-bold mb-1">GST Number</label>
                                    <p class="mb-0 text-dark fw-semibold">{{ $vendor->gst ?? 'Not Provided' }}</p>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="text-muted small fw-bold mb-1">Bank Name</label>
                                    <p class="mb-0 text-dark fw-semibold">{{ $vendor->bank ?? '-' }}</p>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="text-muted small fw-bold mb-1">IFSC Code</label>
                                    <p class="mb-0 text-dark font-monospace text-primary fw-semibold">{{ $vendor->ifsc ?? '-' }}</p>
                                </div>
                            </div>

                            <!-- Section 3: Detailed Location -->
                            <div class="row">
                                <div class="col-12"><h6 class="text-uppercase text-muted fw-bold small mb-3 ls-1">Detailed Location</h6></div>
                                
                                <div class="col-md-4 mb-3">
                                    <label class="text-muted small fw-bold mb-1">State</label>
                                    <p class="mb-0 text-dark">{{ $vendor->state ?? '-' }}</p>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="text-muted small fw-bold mb-1">District</label>
                                    <p class="mb-0 text-dark">{{ $vendor->district ?? '-' }}</p>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="text-muted small fw-bold mb-1">Pincode</label>
                                    <p class="mb-0 text-dark font-monospace">{{ $vendor->pincode ?? '-' }}</p>
                                </div>

                                <div class="col-12">
                                    <div class="mt-2 p-3 rounded-3 bg-light border-dashed">
                                        <label class="text-muted small fw-bold mb-1 d-block"><i class="fa fa-map-marker-alt me-1"></i> Shop Address</label>
                                        <span class="text-dark">{{ $vendor->address ?? 'No address provided.' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- New: System Info Card -->
                    <div class="pure-card rounded-4 border-0 shadow-sm overflow-hidden mt-4">
                        <div class="pure-card-header bg-white border-bottom py-3 px-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-warning-subtle text-warning rounded-3 p-2">
                                    <i class="fa fa-cog fs-5"></i>
                                </div>
                                <h5 class="mb-0 fw-bold text-dark">System & Registration Details</h5>
                            </div>
                        </div>
                        <div class="pure-card-body p-4">
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="text-muted small fw-bold mb-1 d-block">Account Created</label>
                                    <span class="text-dark">{{ $vendor->created_at->format('d M Y, h:i A') }}</span>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small fw-bold mb-1 d-block">Availability Status</label>
                                    @if($vendor->available)
                                        <span class="badge bg-success-subtle text-success border-success border-opacity-25 fw-medium">Available</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border-danger border-opacity-25 fw-medium">Busy / Offline</span>
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small fw-bold mb-1 d-block">Verification OTP (Latest)</label>
                                    <span class="text-dark font-monospace">{{ $vendor->otp ?? 'N/A' }}</span>
                                    @if($vendor->otp_expire_at)
                                        <div class="small text-muted mt-1">Exp: {{ \Carbon\Carbon::parse($vendor->otp_expire_at)->diffForHumans() }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Products/Items Section -->
                    <div class="pure-card rounded-4 border-0 shadow-sm overflow-hidden mt-4">
                        <div class="pure-card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-info-subtle text-info rounded-3 p-2">
                                    <i class="fa fa-boxes fs-5"></i>
                                </div>
                                <h5 class="mb-0 fw-bold text-dark">Added Products / Items</h5>
                            </div>
                            <span class="badge bg-info text-white rounded-pill px-3">
                                {{ $vendor->category == 'Grocery' ? $vendor->groceries->count() : $vendor->foodItems->count() }} Items
                            </span>
                        </div>
                        <div class="pure-card-body p-4">
                            @php
                                $items = $vendor->category == 'Grocery' ? $vendor->groceries : $vendor->foodItems;
                            @endphp
                            
                            @if($items->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($items as $idx => $item)
                                                <tr>
                                                    <td>{{ $idx + 1 }}</td>
                                                    <td class="fw-bold">{{ $item->product_name ?? $item->name }}</td>
                                                    <td>
                                                        @if(isset($item->status))
                                                            <span class="badge bg-{{ $item->status ? 'success' : 'danger' }}-subtle text-{{ $item->status ? 'success' : 'danger' }} small">
                                                                {{ $item->status ? 'Active' : 'Inactive' }}
                                                            </span>
                                                        @else
                                                            <span class="badge bg-success-subtle text-success small">Active</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($vendor->category == 'Grocery')
                                                            <a href="{{ route('grocery.show', $item->id) }}" class="btn btn-xs btn-outline-info">Details</a>
                                                        @else
                                                            <a href="{{ route('food-item.show', $item->id) }}" class="btn btn-xs btn-outline-info">Details</a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="fa fa-box-open fs-2 text-muted mb-3 d-block"></i>
                                    <p class="text-muted">No products have been added by this vendor yet.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Right Column: Documents Gallery -->
                <div class="col-xl-4">
                    <div class="pure-card rounded-4 border-0 shadow-sm overflow-hidden">
                        <div class="pure-card-header bg-white border-bottom py-3 px-4">
                            <h5 class="mb-0 fw-bold text-dark">Verification Documents</h5>
                        </div>

                        <div class="pure-card-body p-4">
                            @php
                                $docs = [
                                    ['label' => 'Aadhar Card', 'image' => $vendor->aadhar_image, 'icon' => 'fa-id-card'],
                                    ['label' => 'PAN Card', 'image' => $vendor->pan_image, 'icon' => 'fa-id-badge'],
                                    ['label' => 'Business License', 'image' => $vendor->license_image, 'icon' => 'fa-file-invoice'],
                                    ['label' => 'GST Document', 'image' => $vendor->gst_doc, 'icon' => 'fa-file-signature']
                                ];
                            @endphp

                            @foreach($docs as $doc)
                                <div class="document-card mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-bold small text-dark"><i class="fa {{ $doc['icon'] }} me-2 text-primary"></i>{{ $doc['label'] }}</span>
                                        @if($doc['image'])
                                            <a href="{{ asset('storage/'.$doc['image']) }}" target="_blank" class="btn btn-xs btn-outline-primary py-0 px-2 small">View Full</a>
                                        @endif
                                    </div>

                                    @if($doc['image'])
                                        <div class="position-relative group rounded-3 border overflow-hidden bg-light" style="height: 160px;">
                                            <img src="{{ url('storage-file/'.$doc['image']) }}" class="w-100 h-100 object-fit-cover transition" alt="{{ $doc['label'] }}">
                                            <!-- Hover Overlay -->
                                            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-dark bg-opacity-25 opacity-0 hover-opacity-100 transition">
                                                <i class="fa fa-search-plus text-white fs-4"></i>
                                            </div>
                                        </div>
                                    @else
                                        <div class="rounded-3 border border-dashed d-flex flex-column align-items-center justify-content-center bg-light" style="height: 160px;">
                                            <i class="fa fa-file-circle-xmark text-muted fs-3 mb-2"></i>
                                            <span class="text-muted small">Document Missing</span>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Extra Styles for Advance Look -->
        <style>
            .bg-light-soft { background-color: #f8f9fa; }
            .ls-1 { letter-spacing: 0.5px; }
            .border-dashed { border-style: dashed !important; }
            .object-fit-cover { object-fit: cover; }
            .transition { transition: all 0.3s ease; }
            .hover-opacity-100:hover { opacity: 1 !important; }
            .group:hover img { transform: scale(1.05); }
            .bg-primary-subtle { background-color: rgba(13, 110, 253, 0.1); }
            .bg-success-subtle { background-color: rgba(25, 135, 84, 0.1); }
            .bg-danger-subtle { background-color: rgba(220, 53, 69, 0.1); }
            .bg-secondary-subtle { background-color: rgba(108, 117, 125, 0.1); }
        </style>
    </div>
</div>
@endsection