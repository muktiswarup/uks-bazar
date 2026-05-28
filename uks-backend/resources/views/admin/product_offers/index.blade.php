@extends('admin.layouts.app')
@section('content')
<div class="app-content-wrapper pt-13 pb-13">
    <div class="container">
        <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
            <div>
                <h2 class="fw-semibold fs-7">Product Offers</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Product Offers</li>
                    </ol>
                </nav>
            </div>
            <div>
                <a href="{{ route('product-offers.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 1V15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M1 8H15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Add Offer
                </a>
            </div>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="pure-card rounded-custom card-bg shadow-custom">
                        <div class="pure-card-header">
                            <h3 class="pure-card-title m-0">All Offers</h3>
                        </div>
                        <div class="pure-card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="data-table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Title</th>
                                            <th>Category</th>
                                            <th>Min Order</th>
                                            <th>Free Product</th>
                                            <th>Variant</th>
                                            <th>Qty</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($offers as $key => $offer)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $offer->title }}</td>
                                            <td>{{ $offer->category->category ?? 'N/A' }}</td>
                                            <td>₹{{ number_format($offer->min_amount, 2) }}</td>
                                            <td>{{ $offer->freeProduct->product_name ?? 'N/A' }}</td>
                                            <td>{{ $offer->freeVariant->quantity ?? '' }} {{ $offer->freeVariant->unit ?? 'N/A' }}</td>
                                            <td>{{ $offer->free_quantity }}</td>
                                            <td>
                                                <span class="badge {{ $offer->status ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $offer->status ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('product-offers.edit', $offer->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                                    <form action="{{ route('product-offers.destroy', $offer->id) }}" method="POST" onsubmit="return confirm('Delete this offer?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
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
