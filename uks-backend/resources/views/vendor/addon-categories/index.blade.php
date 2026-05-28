@extends('vendor.layouts.app')

@section('content')
    <div class="app-content-wrapper pt-13 pb-13">
        <div class="container">

            <!-- Breadcrumb Start -->
            <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
                <div>
                    <h2 class="fw-semibold fs-7">Addon Category Management</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('vendor.dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                Addon Categories
                            </li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('addon-categories.create') }}" class="btn btn-primary shadow-sm px-4">
                        <i class="fa fa-plus me-1"></i> Add New Category
                    </a>
                </div>
            </div>
            <!-- Breadcrumb End -->

            <!-- Page Content Start -->
            <div class="page-content">
                <div class="row">
                    <div class="col-12">
                        <div class="pure-card rounded-custom card-bg shadow-custom">

                            <div class="pure-card-header d-flex flex-wrap align-items-center justify-content-between gap-7">
                                <h3 class="pure-card-title d-flex align-items-center gap-2 m-0">
                                    <span class="text-primary d-flex align-items-center">
                                        <i class="fa fa-list-ul"></i>
                                    </span>
                                    Addon Categories List
                                </h3>
                            </div>

                            <div class="pure-card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle" id="data-table">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 50px;">#</th>
                                                <th>Category Name</th>
                                                <th class="text-center">Min Select</th>
                                                <th class="text-center">Max Select</th>
                                                <th class="text-center">Status</th>
                                                <th>Created At</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($addonCategories as $key => $category)
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>
                                                        <div class="fw-bold text-dark">{{ $category->name }}</div>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge bg-light text-dark border px-3">
                                                            {{ $category->min_select }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge bg-light text-dark border px-3">
                                                            {{ $category->max_select }}
                                                        </span>
                                                    </td>

                                                    <!-- Status -->
                                                    <td class="text-center">
                                                        @if ($category->status)
                                                            <span
                                                                class="badge bg-success-subtle text-success border border-success-subtle px-3">
                                                                Active
                                                            </span>
                                                        @else
                                                            <span
                                                                class="badge bg-danger-subtle text-danger border border-danger-subtle px-3">
                                                                Inactive
                                                            </span>
                                                        @endif
                                                    </td>

                                                    <!-- Created At -->
                                                    <td>
                                                        <small class="text-muted">
                                                            {{ $category->created_at->format('d M, Y') }}
                                                        </small>
                                                    </td>

                                                    <!-- Action -->
                                                    <td class="text-center">
                                                        <div class="d-flex gap-2 justify-content-center">
                                                            <a href="{{ route('addon-categories.edit', $category->id) }}"
                                                                class="btn btn-sm btn-primary px-3">
                                                                <i class="fa fa-edit me-1"></i> Edit
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center py-4 text-muted">
                                                        No addon categories found.
                                                    </td>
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
@endsection
