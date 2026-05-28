@extends('admin.layouts.app')
@section('content')
<div class="app-content-wrapper pt-13 pb-13">
    <div class="container">
        <!-- breadcrumb Start -->
        <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
            <div class="">
                <h2 class="fw-semibold fs-7">Food Menu</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Food Menu List</li>
                    </ol>
                </nav>
            </div>
            <div class="">
                <button type="button" class="btn btn-primary d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#addFoodMenuModal">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 1V15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M1 8H15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Add New Menu
                </button>
            </div>
        </div>
        <!-- breadcrumb end -->

        <!-- Table -->
        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="pure-card rounded-custom card-bg shadow-custom">
                        <div class="pure-card-header d-flex flex-wrap align-items-center justify-content-between gap-7">
                            <h3 class="pure-card-title d-flex align-items-center gap-2 m-0">
                                <span class="text-primary d-flex align-items-center">
                                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M20.5791 4.54593C20.4972 4.43471 20.3851 4.34929 20.2561 4.2998L11.0261 0.807792C10.9388 0.769675 10.8445 0.75 10.7492 0.75C10.6539 0.75 10.5596 0.769675 10.4723 0.807792L1.24233 4.36133C1.12038 4.39363 1.00901 4.45727 0.919277 4.54593C0.811822 4.67593 0.752106 4.83879 0.750061 5.00743V16.268C0.752056 16.4216 0.800012 16.5711 0.887749 16.6973C0.975487 16.8234 1.09898 16.9203 1.24233 16.9756L10.4723 20.5292H10.7492H11.0261L20.2561 16.9756C20.3994 16.9203 20.5229 16.8234 20.6106 16.6973C20.6984 16.5711 20.7463 16.4216 20.7483 16.268V5.06896C20.7613 4.87934 20.7007 4.692 20.5791 4.54593V4.54593Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M10.7491 20.6368V8.39169" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M10.7491 8.39169V20.6368" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M0.919373 4.60745L10.7493 8.39174L20.5792 4.60745" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                                All Food Menus
                            </h3>
                        </div>
                        <div class="pure-card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="data-table">
                                    <thead>
                                        <tr>
                                            <th>
                                                <input type="checkbox" class="form-check-input select-all">
                                            </th>
                                            <th>#</th>
                                            <th>Image</th>
                                            <th>Name</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($foodMenus as $key => $menu)
                                        <tr>
                                            <td>
                                                <input type="checkbox" class="form-check-input row-checkbox" value="{{ $menu->id }}">
                                            </td>
                                            <td>{{ $key + 1 }}</td>
                                            <td>
                                                @if($menu->image)
                                                    <img src="{{ url('storage-file/'.$menu->image) }}" width="150" style="border-radius: 10px;">
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>{{ $menu->name }}</td>
                                            <td>
                                                <span class="badge {{ $menu->status ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $menu->status ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <button class="btn btn-sm btn-primary edit-btn"
                                                        data-id="{{ $menu->id }}"
                                                        data-name="{{ $menu->name }}"
                                                        data-status="{{ $menu->status }}"
                                                        data-image="{{ asset('storage/'.$menu->image) }}"
                                                        data-bs-toggle="modal" data-bs-target="#editFoodMenuModal">
                                                        Edit
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">No data found.</td>
                                            </tr>
                                        @endforelse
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
<div class="modal fade" id="addFoodMenuModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Food Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('food-menu.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Menu Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Italian, Chinese" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Menu Image <span class="text-danger">*</span></label>
                        <input type="file" name="image" class="form-control" accept="image/*" required>
                        <small class="text-muted">Recommended size: 800x800px</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editFoodMenuModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Food Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Menu Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Menu Image</label>
                        <div class="mb-2">
                            <img id="current_image" src="" alt="Current" class="rounded border" style="width: 100px; height: 100px; object-fit: cover;">
                        </div>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted">Leave blank to keep current image</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" id="edit_status" class="form-select">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Edit Logic
        const editButtons = document.querySelectorAll('.edit-btn');
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const status = this.getAttribute('data-status');
                const image = this.getAttribute('data-image');

                document.getElementById('edit_name').value = name;
                document.getElementById('edit_status').value = status;
                document.getElementById('current_image').src = image;
                document.getElementById('editForm').action = `{{ url('admin/food-menu') }}/${id}`;
            });
        });

        // Select All Checkbox Logic
        const selectAll = document.querySelector('.select-all');
        const checkboxes = document.querySelectorAll('.row-checkbox');
        if(selectAll) {
            selectAll.addEventListener('change', function() {
                checkboxes.forEach(cb => cb.checked = this.checked);
            });
        }
    });
</script>
@endsection
