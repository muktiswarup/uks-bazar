@extends('admin.layouts.app')
@section('content')

<div class="app-content-wrapper pt-13 pb-13">
    <div class="container">

        <!-- Header -->
        <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
            <div>
                <h2 class="fw-semibold fs-7">Banners</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">
                                Home
                            </a>
                        </li>
                        <li class="breadcrumb-item active">
                            All Banners
                        </li>
                    </ol>
                </nav>
            </div>
            <div>
                <a href="{{ route('banner.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M8 1V15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        <path d="M1 8H15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                    Add Banner
                </a>
            </div>
        </div>


        <!-- Table -->
        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="pure-card rounded-custom card-bg shadow-custom">
                        <div class="pure-card-header d-flex flex-wrap align-items-center justify-content-between gap-7">
                            <h3 class="pure-card-title d-flex align-items-center gap-2 m-0">
                                <span class="text-primary d-flex align-items-center">
                                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none">
                                        <path d="M20.5791 4.54593..." stroke="currentColor" stroke-width="1.5" />
                                    </svg>
                                </span>
                                All Banners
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
                                            <th>Banner Type</th>
                                            <th>Title</th>
                                            <th>Image</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($banners as $key => $banner)
                                        <tr>
                                            <td>
                                                <input type="checkbox" class="form-check-input row-checkbox" value="{{ $banner->id }}">
                                            </td>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $banner->banner_type_label }}</td>
                                            <td>{{ $banner->title ?? '-' }}</td>
                                            <td>
                                                @if($banner->image)
                                                    <img src="{{ url('storage-file/'.$banner->image) }}" width="120" height="100" style="border-radius:8px;">
                                                @else
                                                    -
                                                @endif
                                            </td>

                                            <td>
                                                @if($banner->status == 1)
                                                    <span class="badge bg-success">
                                                        Active
                                                    </span>
                                                @else
                                                    <span class="badge bg-danger">
                                                        Inactive
                                                    </span>
                                                @endif
                                            </td>

                                            <td>
                                                <a href="{{ route('banner.edit',$banner->id) }}"
                                                   class="btn btn-sm btn-primary">
                                                    Edit
                                                </a>
                                                <form action="{{ route('banner.destroy',$banner->id) }}"
                                                      method="POST"
                                                      style="display:inline-block;">

                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="btn btn-sm btn-danger"
                                                            onclick="return confirm('Are you sure?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center">
                                                    No banners found.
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
