@extends('vendor.layouts.app')
@section('content')

<div class="app-content-wrapper pt-13 pb-13">
    <div class="container">
        <!-- Breadcrumb Start -->
        <div class="page-header pb-7 d-flex justify-content-between align-items-center gap-6 flex-wrap">
            <div>
                <h2 class="fw-semibold fs-7">
                    Notifications
                </h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('vendor.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Notifications</li>
                    </ol>
                </nav>
            </div>
            
            <div class="d-flex gap-2 align-items-center">
                @if(auth('vendor')->user()->unreadNotifications->count() > 0)
                    <form action="{{ route('vendor.notifications.mark-all-read') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary btn-sm">Mark All as Read</button>
                    </form>
                @endif
            </div>
        </div>
        <!-- Breadcrumb End -->

        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="pure-card rounded-custom card-bg shadow-custom">
                        <div class="pure-card-body p-0">
                            <div class="list-group list-group-flush">
                                @forelse($notifications as $notification)
                                    <div class="list-group-item p-4 {{ $notification->read_at ? 'bg-light' : 'bg-white' }} border-bottom">
                                        <div class="d-flex justify-content-between align-items-start gap-3">
                                            <div class="flex-grow-1">
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <span class="badge {{ $notification->read_at ? 'bg-secondary' : 'bg-primary' }}">
                                                        {{ $notification->read_at ? 'Read' : 'New' }}
                                                    </span>
                                                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                                </div>
                                                <h6 class="mb-2 fw-semibold text-dark">
                                                    {{ $notification->data['message'] }}
                                                </h6>
                                                
                                                <div class="bg-gray-100 p-3 rounded-3 mb-2" style="background-color: #f8f9fa;">
                                                    <p class="mb-2 small fw-bold text-uppercase text-muted">Items Ordered:</p>
                                                    <ul class="mb-0 small ps-3">
                                                        @foreach($notification->data['items'] as $item)
                                                            <li>
                                                                {{ $item['name'] }} 
                                                                <span class="text-muted">(x{{ $item['quantity'] }}) - ₹{{ number_format($item['price'], 2) }}</span>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                                
                                                <div class="d-flex gap-2">
                                                    @if(!$notification->read_at)
                                                        <form action="{{ route('vendor.notifications.mark-read', $notification->id) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="btn btn-link p-0 text-primary small text-decoration-none">
                                                                Mark as read
                                                            </button>
                                                        </form>
                                                    @endif
                                                    <form action="{{ route('vendor.notifications.destroy', $notification->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-link p-0 text-danger small text-decoration-none">
                                                            Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                            <a href="{{ route('vendor.orders.index') }}" class="btn btn-sm btn-outline-secondary">
                                                View Order
                                            </a>
                                        </div>
                                    </div>
                                @empty
                                    <div class="p-5 text-center text-muted">
                                        <i class="fa fa-bell-slash fs-1 mb-3 d-block"></i>
                                        No notifications found.
                                    </div>
                                @endforelse
                            </div>
                            
                            <div class="p-4 border-top">
                                {{ $notifications->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if (session('success'))
    <div id="success-message" style="display: none;">{{ session('success') }}</div>
@endif

@endsection
