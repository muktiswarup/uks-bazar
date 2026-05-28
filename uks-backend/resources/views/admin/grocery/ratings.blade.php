@extends('admin.layouts.app')
@section('content')
    <div class="app-content-wrapper pt-13 pb-13">
        <div class="container">
            <!-- breadcrumb Start -->
            <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
                <div class="">
                    <h2 class="fw-semibold fs-7">Product Ratings</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Grocery</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Ratings</li>
                        </ol>
                    </nav>
                </div>
                <div class="">
                    <a href="javascript:history.back()" class="btn btn-secondary d-flex align-items-center gap-2">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 12H5M12 19l-7-7 7-7" />
                        </svg>
                        Back to Products
                    </a>
                </div>
            </div>
            <!-- breadcrumb end -->

            <!-- Table Content -->
            <div class="page-content">
                <div class="row">
                    <div class="col-12">
                        <div class="pure-card rounded-custom card-bg shadow-custom">
                            <div class="pure-card-header d-flex flex-wrap align-items-center justify-content-between gap-7">
                                <h3 class="pure-card-title d-flex align-items-center gap-2 m-0">
                                    <span class="text-primary d-flex align-items-center">
                                        <svg width="22" height="22" viewBox="0 0 22 22" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M20.5791 4.54593C20.4972 4.43471 20.3851 4.34929 20.2561 4.2998L11.0261 0.807792C10.9388 0.769675 10.8445 0.75 10.7492 0.75C10.6539 0.75 10.5596 0.769675 10.4723 0.807792L1.24233 4.36133C1.12038 4.39363 1.00901 4.45727 0.919277 4.54593C0.811822 4.67593 0.752106 4.83879 0.750061 5.00743V16.268C0.752056 16.4216 0.800012 16.5711 0.887749 16.6973C0.975487 16.8234 1.09898 16.9203 1.24233 16.9756L10.4723 20.5292H10.7492H11.0261L20.2561 16.9756C20.3994 16.9203 20.5229 16.8234 20.6106 16.6973C20.6984 16.5711 20.7463 16.4216 20.7483 16.268V5.06896C20.7613 4.87934 20.7007 4.692 20.5791 4.54593V4.54593Z"
                                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                            <path d="M10.7491 20.6368V8.39169" stroke="currentColor" stroke-width="1.5"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M10.7491 8.39169V20.6368" stroke="currentColor" stroke-width="1.5"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M0.919373 4.60745L10.7493 8.39174L20.5792 4.60745"
                                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </span>
                                    Ratings for: {{ $grocery->product_name }}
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
                                                <th>User</th>
                                                <th>Rating</th>
                                                <th>Review</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($grocery->ratings as $key => $rating)
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" class="form-check-input row-checkbox"
                                                            value="{{ $rating->id }}">
                                                    </td>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td class="fw-bold">
                                                        {{ $rating->user->name ?? 'Guest' }}
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-warning text-dark">
                                                            ⭐ {{ $rating->rating }} / 5
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="text-wrap" style="max-width: 300px;">
                                                            {{ $rating->review ?? '-' }}
                                                        </div>
                                                    </td>
                                                    <td>
                                                        {{ $rating->created_at->format('d M, Y') }}
                                                    </td>
                                                </tr>
                                            @empty
                                                <td></td>
                                                <td></td>
                                                <td class="text-center">No Ratings Found</td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Select All Checkbox Logic
            const selectAll = document.querySelector('.select-all');
            const checkboxes = document.querySelectorAll('.row-checkbox');
            if (selectAll) {
                selectAll.addEventListener('change', function() {
                    checkboxes.forEach(cb => cb.checked = this.checked);
                });
            }
        });
    </script>
@endsection
