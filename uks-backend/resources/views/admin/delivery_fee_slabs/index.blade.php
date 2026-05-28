@extends('admin.layouts.app')

@section('content')
<div class="app-content-wrapper pt-13 pb-13">
    <div class="container">
        <!-- breadcrumb Start -->
        <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
            <div>
                <h2 class="fw-semibold fs-7">{{ ucfirst($type) }} Delivery Fee Slabs</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">{{ ucfirst($type) }} Fee Slabs</li>
                    </ol>
                </nav>
            </div>
            <div>
                <button type="button" class="btn btn-primary d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#addSlabModal">
                    <i class="fa fa-plus"></i> Add New {{ ucfirst($type) }} Slab
                </button>
            </div>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="pure-card rounded-custom card-bg shadow-custom">
                        <div class="pure-card-header d-flex flex-wrap align-items-center justify-content-between gap-7">
                            <h3 class="pure-card-title d-flex align-items-center gap-2 m-0">
                                <span class="text-primary"><i class="fa fa-truck-fast"></i></span> {{ ucfirst($type) }} Configuration List
                            </h3>
                        </div>

                        <div class="pure-card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle" id="data-table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Min Distance (KM)</th>
                                            <th>Max Distance (KM)</th>
                                            <th>Fee Activity</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($slabs as $key => $slab)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $slab->min_distance_km }} KM</td>
                                            <td>{{ $slab->max_distance_km }} KM</td>
                                            <td><span class="fw-bold text-primary">₹{{ $slab->fee_amount }}</span></td>
                                            <td>
                                                <form action="{{ route('delivery-fee-slabs.changeStatus', $slab->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="btn btn-sm btn-{{ $slab->status == 1 ? 'success' : 'danger' }}">
                                                        {{ $slab->status == 1 ? 'Active' : 'Inactive' }}
                                                    </button>
                                                </form>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <button type="button" class="btn btn-sm btn-info text-white edit-btn" 
                                                        data-id="{{ $slab->id }}" 
                                                        data-min="{{ $slab->min_distance_km }}"
                                                        data-max="{{ $slab->max_distance_km }}"
                                                        data-fee="{{ $slab->fee_amount }}">
                                                        <i class="fa fa-edit"></i> Edit
                                                    </button>
                                                    <form action="{{ route('delivery-fee-slabs.destroy', $slab->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this slab?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addSlabModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Add New {{ ucfirst($type) }} Delivery Fee Slab</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('delivery-fee-slabs.store', $type) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Min Distance (KM)</label>
                            <input type="number" step="0.01" name="min_distance_km" class="form-control" placeholder="0.00" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Max Distance (KM)</label>
                            <input type="number" step="0.01" name="max_distance_km" class="form-control" placeholder="5.00" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Fee Amount (₹)</label>
                            <input type="number" step="0.01" name="fee_amount" class="form-control" placeholder="40.00" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Save Slab</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editSlabModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Edit {{ ucfirst($type) }} Delivery Fee Slab</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Min Distance (KM)</label>
                            <input type="number" step="0.01" name="min_distance_km" id="edit_min" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Max Distance (KM)</label>
                            <input type="number" step="0.01" name="max_distance_km" id="edit_max" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Fee Amount (₹)</label>
                            <input type="number" step="0.01" name="fee_amount" id="edit_fee" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-info text-white px-4">Update Slab</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('.edit-btn').on('click', function() {
            const id = $(this).data('id');
            const min = $(this).data('min');
            const max = $(this).data('max');
            const fee = $(this).data('fee');

            $('#edit_min').val(min);
            $('#edit_max').val(max);
            $('#edit_fee').val(fee);
            $('#editForm').attr('action', `/admin/delivery-fee-slabs/${id}`);
            
            $('#editSlabModal').modal('show');
        });
    });
</script>
@endpush

@endsection
