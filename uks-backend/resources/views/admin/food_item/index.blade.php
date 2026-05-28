@extends('admin.layouts.app')
@section('content')
    <div class="app-content-wrapper pt-13 pb-13">
        <div class="container">
            <!-- breadcrumb Start -->
            <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
                <div class="">
                    <h2 class="fw-semibold fs-7">Food Items</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Food Item List</li>
                        </ol>
                    </nav>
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
                                    All Food Items
                                </h3>
                            </div>
                            <div class="pure-card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="data-table">
                                        <thead>
                                            <tr>
                                                <th><input type="checkbox" class="form-check-input select-all"></th>
                                                <th>#</th>
                                                <th>Image</th>
                                                <th>Name</th>
                                                <th>Category</th>
                                                <th>Price</th>
                                                <th>Delivery (₹)</th>
                                                <th>Profit (₹)</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($foodItems as $key => $item)
                                                <tr class="{{ $item->admin_profit_percent > 0 ? 'table-success' : '' }}">
                                                    <td>
                                                        <input type="checkbox" class="form-check-input row-checkbox"
                                                            value="{{ $item->id }}">
                                                    </td>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>
                                                        @if ($item->image)
                                                            <img src="{{ asset('storage/' . $item->image) }}" width="150"
                                                                style="border-radius: 10px;">
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                    <td>{{ $item->name }}</td>
                                                    <td>
                                                        <span class="badge bg-info-subtle text-info border border-info-subtle">
                                                            {{ $item->menu->name ?? 'N/A' }}
                                                        </span>
                                                    </td>
                                                    <td class="text-primary fw-bold">
                                                        @php
                                                            $minVariant = $item->variants->sortBy('price')->first();
                                                        @endphp
                                                        ₹{{ number_format($minVariant->price ?? 0, 2) }}
                                                        {{ $minVariant ? '/ ' . $minVariant->unit : '' }}
                                                    </td>
                                                    <!-- Delivery Charge Form -->
                                                    <td>
                                                        <form action="{{ route('food-item.updateDelivery', $item->id) }}"
                                                            method="POST" class="d-flex align-items-center gap-1">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="number" name="delivery_charge"
                                                                value="{{ $item->delivery_charge }}"
                                                                class="form-control form-control-sm" style="width:100px;">
                                                            <button type="submit" class="btn btn-sm btn-success px-2"
                                                                title="Update">
                                                                <i class="fa fa-check"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                    <!-- Profit Percent Form -->
                                                    <td>
                                                        <form action="{{ route('food-item.updateProfit', $item->id) }}"
                                                            method="POST" class="d-flex align-items-center gap-1">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="number" name="admin_profit_percent"
                                                                value="{{ $item->admin_profit_percent }}"
                                                                class="form-control form-control-sm" style="width:100px;">
                                                            <button type="submit" class="btn btn-sm btn-success px-2"
                                                                title="Update">
                                                                <i class="fa fa-check"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge {{ $item->status ? 'bg-success' : 'bg-danger' }}">
                                                            {{ $item->status ? 'Active' : 'Inactive' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('food-item.show', $item->id) }}"
                                                            class="btn btn-sm btn-info text-white">
                                                            <i class="fa fa-eye me-1"></i> View
                                                        </a>

                                                        <a href="{{ route('food-item.ratings', $item->id) }}"
                                                            class="btn btn-sm btn-warning text-white">
                                                            <i class="fa fa-star me-1"></i> Reviews
                                                        </a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td class="text-center py-4">No data found.</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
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
