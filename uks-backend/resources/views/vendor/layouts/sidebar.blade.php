<style>
    /* Active Menu */
    .active-menu {
        background-color: var(--bs-primary);
        color: var(--bs-white) !important;
        box-shadow: 0 1px 2px 0 rgba(55, 17, 184, 0.25), 0 0 1px 0 #3E18BE;
        border-radius: 6px;
    }

    /* Hover Effect */
    .menu-link:hover {
        background-color: var(--bs-primary);
        color: var(--bs-white) !important;
        box-shadow: 0 1px 2px 0 rgba(55, 17, 184, 0.25), 0 0 1px 0 #3E18BE;
    }

    /* Rotate Arrow When Open */
    .has-dropdown.open .menu-arrow {
        transform: rotate(90deg);
    }
</style>
<div id="app-sidebar" class="app-sidebar overflow-hidden">
    <div class="app-sidebar-wrapper">
        <div class="app-sidebar-header d-flex align-items-center justify-content-between">
            <a href="./index.html" class="app-sidebar-logo">
                <img class="app-main-logo logo-black" width="105" src="{{ asset('assets/image/logo.png') }}"
                    alt="Conca" style="margin-left: 30px;">
                <img class="app-main-logo logo-white d-none" width="105" src="{{ asset('assets/image/logo.png') }}"
                    alt="Conca" style="margin-left: 30px;">
            </a>

            <button type="button" class="app-sidebar-close-btn app-sidebar-mobile-close d-xl-none">
                <svg width="20" height="12" viewBox="0 0 20 12" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M10.6923 10.2857L6.53846 6M6.53846 6L10.6923 1.71429M6.53846 6L19 6M1 11L1 1"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
        </div>

        <!-- sidebar menu -->
        <div id="app-sidebar-menu" class="app-sidebar-menu">
            <ul>
                <li class="app-sidebar-menu-item">
                    <a href="{{ route('vendor.dashboard') }}"
                        class="menu-link d-flex align-items-center {{ request()->routeIs('vendor.dashboard') ? 'active-menu' : '' }}">
                        <span class="menu-icon flex-shrink-0">
                            <svg width="17" height="17" viewBox="0 0 17 17" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect x="0.75" y="0.75" width="6.00021" height="7.5" rx="1.5"
                                    stroke="currentColor" stroke-width="1.5" />
                                <rect x="0.75" y="11.2499" width="6.00021" height="4.5" rx="1.5"
                                    stroke="currentColor" stroke-width="1.5" />
                                <rect x="9.74976" y="8.25" width="6.00021" height="7.5" rx="1.5"
                                    stroke="currentColor" stroke-width="1.5" />
                                <rect x="9.74976" y="0.75" width="6.00021" height="4.5" rx="1.5"
                                    stroke="currentColor" stroke-width="1.5" />
                            </svg>
                        </span>
                        <span class="menu-title flex-grow-1">Dashboard</span>
                    </a>
                </li>


                <li class="app-sidebar-menu-item">
                    <a href="{{ route('vendor.notifications.index') }}"
                        class="menu-link d-flex align-items-center {{ request()->routeIs('vendor.notifications.index') ? 'active-menu' : '' }}">
                        <span class="menu-icon flex-shrink-0">
                            <i class="fa fa-bell"></i>
                        </span>
                        <span class="menu-title flex-grow-1">Notifications</span>
                        @php
                            $unreadCount = auth('vendor')->user()->unreadNotifications->count();
                        @endphp
                        @if ($unreadCount > 0)
                            <span class="badge bg-danger rounded-pill ms-2">{{ $unreadCount }}</span>
                        @endif
                    </a>
                </li>
                @if (Auth::guard('vendor')->user()->category == 'Grocery')
                    <li class="app-sidebar-menu-item has-dropdown">
                        <a href="javascript:void(0);"
                            class="menu-link d-flex align-items-center {{ request()->routeIs('products.*') ? 'open' : '' }}">
                            <span class="menu-icon flex-shrink-0">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3 9L5 3H19L21 9" stroke="currentColor" stroke-width="1.5"
                                        stroke-linejoin="round" />
                                    <path d="M3 9H21V20H3V9Z" stroke="currentColor" stroke-width="1.5"
                                        stroke-linejoin="round" />
                                    <path d="M9 20V14H15V20" stroke="currentColor" stroke-width="1.5"
                                        stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span class="menu-title flex-grow-1">
                                All Products
                            </span>
                            <span class="menu-arrow flex-shrink-0 d-flex align-items-center justify-content-center">
                                <svg width="6" height="10" viewBox="0 0 6 10" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 9L5 5L1 1" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                        </a>

                        <ul class="app-sidebar-submenu">
                            <li class="app-sidebar-menu-item">
                                <a href="{{ route('products.index') }}"
                                    class="menu-link d-flex align-items-center {{ request()->routeIs('products.index') ? 'active-menu' : '' }}">
                                    <span class="menu-title flex-grow-1">Product List</span>
                                </a>
                            </li>
                            <li class="app-sidebar-menu-item">
                                <a href="{{ route('products.create') }}"
                                    class="menu-link d-flex align-items-center {{ request()->routeIs('products.create') ? 'active-menu' : '' }}{{ request()->routeIs('products.edit') ? 'active-menu' : '' }}">
                                    <span class="menu-title flex-grow-1">Add Product</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                <li class="app-sidebar-menu-item">
                    <a href="{{ route('vendor.orders.index') }}"
                        class="menu-link d-flex align-items-center {{ request()->routeIs('vendor.orders.index') ? 'active-menu' : '' }}">
                        <span class="menu-icon flex-shrink-0">
                            <i class="fa fa-shopping-cart"></i>
                        </span>
                        <span class="menu-title flex-grow-1">Orders</span>
                    </a>
                </li>

                <li class="app-sidebar-menu-item">
                    <a href="{{ route('vendor.orders.complete') }}"
                        class="menu-link d-flex align-items-center {{ request()->routeIs('vendor.orders.complete') ? 'active-menu' : '' }}">
                        <span class="menu-icon flex-shrink-0">
                            <i class="fa fa-check-circle"></i>
                        </span>
                        <span class="menu-title flex-grow-1">Completed Orders</span>
                    </a>
                </li>

                <li class="app-sidebar-menu-item">
                    <a href="{{ route('vendor.wallet.index') }}"
                        class="menu-link d-flex align-items-center {{ request()->routeIs('vendor.wallet.index') ? 'active-menu' : '' }}">
                        <span class="menu-icon flex-shrink-0">
                            <i class="fa fa-wallet"></i>
                        </span>
                        <span class="menu-title flex-grow-1">Earnings & Wallet</span>
                    </a>
                </li>

                @if (Auth::guard('vendor')->user()->category == 'Restaurant')
                    <li class="app-sidebar-menu-item has-dropdown">
                        <a href="javascript:void(0);"
                            class="menu-link d-flex align-items-center {{ request()->routeIs('products.*') ? 'open' : '' }}">
                            <span class="menu-icon flex-shrink-0">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3 9L5 3H19L21 9" stroke="currentColor" stroke-width="1.5"
                                        stroke-linejoin="round" />
                                    <path d="M3 9H21V20H3V9Z" stroke="currentColor" stroke-width="1.5"
                                        stroke-linejoin="round" />
                                    <path d="M9 20V14H15V20" stroke="currentColor" stroke-width="1.5"
                                        stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span class="menu-title flex-grow-1">
                                All Food Items
                            </span>
                            <span class="menu-arrow flex-shrink-0 d-flex align-items-center justify-content-center">
                                <svg width="6" height="10" viewBox="0 0 6 10" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 9L5 5L1 1" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                        </a>

                        <ul class="app-sidebar-submenu">
                            <li class="app-sidebar-menu-item">
                                <a href="{{ route('food-items.index') }}"
                                    class="menu-link d-flex align-items-center {{ request()->routeIs('food-items.index') ? 'active-menu' : '' }}">
                                    <span class="menu-title flex-grow-1">Food Items List</span>
                                </a>
                            </li>
                            <li class="app-sidebar-menu-item">
                                <a href="{{ route('food-items.create') }}"
                                    class="menu-link d-flex align-items-center {{ request()->routeIs('food-items.create') ? 'active-menu' : '' }}{{ request()->routeIs('products.edit') ? 'active-menu' : '' }}">
                                    <span class="menu-title flex-grow-1">Add Food Items</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif


                @if (Auth::guard('vendor')->user()->category == 'Restaurant')
                    <li class="app-sidebar-menu-item has-dropdown">
                        <a href="javascript:void(0);" class="menu-link d-flex align-items-center {{ request()->routeIs('addon-categories.*') || request()->routeIs('addons.*') ? 'open' : '' }}">
                            <span class="menu-icon flex-shrink-0">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none">
                                    <path d="M4 4H20V8H4V4Z" stroke="currentColor" stroke-width="1.5"/>
                                    <path d="M4 10H20V20H4V10Z" stroke="currentColor" stroke-width="1.5"/>
                                </svg>
                            </span>
                            <span class="menu-title flex-grow-1">
                                Food Add-ons
                            </span>
                            <span class="menu-arrow flex-shrink-0">
                                <svg width="6" height="10" viewBox="0 0 6 10" fill="none">
                                    <path d="M1 9L5 5L1 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        </a>

                        <ul class="app-sidebar-submenu">
                            {{-- Add-on Categories --}}
                            <li class="app-sidebar-menu-item">
                                <a href="{{ route('addon-categories.create') }}" class="menu-link d-flex align-items-center  {{ request()->routeIs('addon-categories.create') ? 'active-menu' : '' }}{{ request()->routeIs('addon-categories.edit') ? 'active-menu' : '' }}">
                                    <span class="menu-title flex-grow-1">
                                        Add-on Categories
                                    </span>
                                </a>
                            </li>
                            {{-- Add-on Categories List --}}
                            <li class="app-sidebar-menu-item">
                                <a href="{{ route('addon-categories.index') }}" class="menu-link d-flex align-items-center  {{ request()->routeIs('addon-categories.index') ? 'active-menu' : '' }}">
                                    <span class="menu-title flex-grow-1">
                                        Add-on Categories List
                                    </span>
                                </a>
                            </li>
                            {{-- Add New Add-on --}}
                            <li class="app-sidebar-menu-item">
                                <a href="{{ route('addons.create') }}"  class="menu-link d-flex align-items-center  {{ request()->routeIs('addons.create') ? 'active-menu' : '' }}">
                                    <span class="menu-title flex-grow-1">
                                        Add New Add-on
                                    </span>
                                </a>
                            </li>

                            {{-- List Add-on --}}
                            <li class="app-sidebar-menu-item">
                                <a href="{{ route('addons.index') }}" class="menu-link d-flex align-items-center  {{ request()->routeIs('addons.index') ? 'active-menu' : '' }}{{ request()->routeIs('addons.edit') ? 'active-menu' : '' }}">
                                    <span class="menu-title flex-grow-1">
                                        List Add-on
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif


                <li class="app-sidebar-menu-item has-dropdown">
                    <a href="javascript:void(0);"
                        class="menu-link d-flex align-items-center {{ request()->routeIs('vendor.profile') || request()->routeIs('vendor.change-password') ? 'open' : '' }}">
                        <span class="menu-icon flex-shrink-0">
                            <i class="fa fa-cog"></i>
                        </span>
                        <span class="menu-title flex-grow-1">Settings</span>
                        <span class="menu-arrow flex-shrink-0 d-flex align-items-center justify-content-center">
                            <svg width="6" height="10" viewBox="0 0 6 10" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 9L5 5L1 1" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    </a>
                    <ul class="app-sidebar-submenu"
                        style="{{ request()->routeIs('vendor.profile') || request()->routeIs('vendor.change-password') ? 'display: block;' : '' }}">
                        <li class="app-sidebar-menu-item">
                            <a href="{{ route('vendor.profile') }}"
                                class="menu-link d-flex align-items-center {{ request()->routeIs('vendor.profile') ? 'active-menu' : '' }}">
                                <span class="menu-title flex-grow-1">My Profile</span>
                            </a>
                        </li>
                        <li class="app-sidebar-menu-item">
                            <a href="{{ route('vendor.change-password') }}"
                                class="menu-link d-flex align-items-center {{ request()->routeIs('vendor.change-password') ? 'active-menu' : '' }}">
                                <span class="menu-title flex-grow-1">Security Settings</span>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
        <div class="app-sidebar-footer">
            <div class="d-flex align-items-center gap-3">
                <div class="avatar rounded-pill">
                    <img src="{{ asset('assets/image/10.jpg') }}" alt="conca">
                </div>
                <div class="">
                    <h6 class="mb-0">{{ Auth::guard('vendor')->user()->name }}</h6>
                    <!-- <span class="text-muted">Vendor</span> -->
                </div>
            </div>
            <div class="">
                <button class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                    <svg width="11" height="15" viewBox="0 0 11 15" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M0.75 5.351L5.24 0.861002C5.2736 0.825912 5.31396 0.797988 5.35865 0.778911C5.40333 0.759835 5.45141 0.75 5.5 0.75C5.54859 0.75 5.59667 0.759835 5.64135 0.778911C5.68604 0.797988 5.7264 0.825912 5.76 0.861002L10.25 5.351"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path
                            d="M0.75 9.151L5.24 13.641C5.2736 13.6761 5.31396 13.704 5.35865 13.7231C5.40333 13.7422 5.45141 13.752 5.5 13.752C5.54859 13.752 5.59667 13.7422 5.64135 13.7231C5.68604 13.704 5.7264 13.6761 5.76 13.641L10.25 9.151"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('vendor.profile') }}">Profile</a></li>
                    <li><a class="dropdown-item" href="{{ route('vendor.change-password') }}">Security</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <a class="dropdown-item" href="javascript:void(0);"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Logout
                        </a>
                        <form id="logout-form" action="{{ route('vendor.logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@if (session('success'))
    <div id="success-message" style="display: none;">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div id="error-message" style="display: none;">{{ session('error') }}</div>
@endif
