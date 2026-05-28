@extends('vendor.layouts.app')

@section('content')
    <div class="app-content-wrapper pt-13 pb-13">
        <div class="container">

            <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
                <div>
                    <h2 class="fw-semibold fs-7">Addon Management</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('vendor.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">All Addons</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('addons.create') }}" class="btn btn-primary shadow-sm px-4">
                        <i class="fa fa-plus me-1"></i> Add New Addon
                    </a>
                </div>
            </div>

            <div class="page-content">
                <div class="row">
                    <div class="col-12">
                        <div class="pure-card rounded-custom card-bg shadow-custom">
                            <div class="pure-card-header p-4">
                                <h3 class="pure-card-title d-flex align-items-center gap-2 m-0">
                                    <span class="text-primary"><i class="fa fa-ice-cream"></i></span>
                                    My Addons List
                                </h3>
                            </div>

                            <div class="pure-card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle" id="data-table">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 50px;">#</th>
                                                <th>Image</th>
                                                <th>Addon Name</th>
                                                <th>Category</th>
                                                <th>Price</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($addons as $key => $addon)
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>
                                                        @php $firstImage = $addon->images->first()?->image; @endphp
                                                        @if ($firstImage)
                                                            <img src="{{ url('storage-file/' . $firstImage) }}" width="55" height="55" class="rounded shadow-sm" style="object-fit: cover;">
                                                        @else
                                                            <span class="badge bg-light text-muted border">No Image</span>
                                                        @endif
                                                    </td>
                                                    <td><div class="fw-bold text-dark">{{ $addon->name }}</div></td>
                                                    <td>
                                                        <span class="badge bg-soft-primary text-primary px-3">
                                                            {{ $addon->category->name ?? 'N/A' }}
                                                        </span>
                                                    </td>
                                                    <td class="fw-bold text-dark">₹{{ number_format($addon->price, 2) }}</td>
                                                    <td class="text-center">
                                                        @if ($addon->status)
                                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3">Active</span>
                                                        @else
                                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3">Inactive</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="d-flex gap-2 justify-content-center">
                                                            <a href="{{ route('addons.edit', $addon->id) }}" class="btn btn-sm btn-primary px-3">
                                                                <i class="fa fa-edit"></i> Edit
                                                            </a>
                                                            <form action="{{ route('addons.destroy', $addon->id) }}" method="POST" onsubmit="return confirm('Delete this addon?')">
                                                                @csrf @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger px-3"><i class="fa fa-trash"></i></button>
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
@endsection
