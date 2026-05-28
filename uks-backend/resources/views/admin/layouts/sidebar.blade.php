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
                <img class="app-main-logo logo-black" width="105" src="{{ asset('assets/image/logo.png') }}" alt="Conca" style="margin-left: 30px;">
                <img class="app-main-logo logo-white d-none" width="105" src="{{ asset('assets/image/logo.png') }}" alt="Conca" style="margin-left: 30px;">
            </a>

            <button type="button" class="app-sidebar-close-btn app-sidebar-mobile-close d-xl-none">
                <svg width="20" height="12" viewBox="0 0 20 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10.6923 10.2857L6.53846 6M6.53846 6L10.6923 1.71429M6.53846 6L19 6M1 11L1 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
        </div>

        <!-- sidebar menu -->
        <div id="app-sidebar-menu" class="app-sidebar-menu">
            <ul>
                <li class="app-sidebar-menu-item">
                    <a href="{{ route('admin.dashboard') }}" class="menu-link d-flex align-items-center {{ request()->routeIs('admin.dashboard') ? 'active-menu' : '' }}">
                        <span class="menu-icon flex-shrink-0">
                            <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="0.75" y="0.75" width="6.00021" height="7.5" rx="1.5" stroke="currentColor" stroke-width="1.5" />
                                <rect x="0.75" y="11.2499" width="6.00021" height="4.5" rx="1.5" stroke="currentColor" stroke-width="1.5" />
                                <rect x="9.74976" y="8.25" width="6.00021" height="7.5" rx="1.5" stroke="currentColor" stroke-width="1.5" />
                                <rect x="9.74976" y="0.75" width="6.00021" height="4.5" rx="1.5" stroke="currentColor" stroke-width="1.5" />
                            </svg>
                        </span>
                        <span class="menu-title flex-grow-1">Dashboard</span>
                    </a>
                </li>
                <li class="app-sidebar-menu-heading">
                    <span>
                        <span class="app-sidebar-menu-heading-line"></span>
                        CONTENT MANAGEMENT
                    </span>
                </li>
                <li class="app-sidebar-menu-item has-dropdown">
                    <a href="javascript:void(0);" class="menu-link d-flex align-items-center {{ (request()->routeIs('banner.*') || request()->routeIs('pages.*')) ? 'open' : '' }}">
                        <span class="menu-icon flex-shrink-0">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M14 2H6C5.46957 2 4.96086 2.21071 4.58579 2.58579
                            C4.21071 2.96086 4 3.46957 4 4V20
                            C4 20.5304 4.21071 21.0391 4.58579 21.4142
                            C4.96086 21.7893 5.46957 22 6 22H18
                            C18.5304 22 19.0391 21.7893 19.4142 21.4142
                            C19.7893 21.0391 20 20.5304 20 20V8L14 2Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M14 2V8H20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M16 13H8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M16 17H8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span class="menu-title flex-grow-1">
                            CONTENT MANAGEMENT
                        </span>
                        <span class="menu-arrow flex-shrink-0 d-flex align-items-center justify-content-center">
                            <svg width="6" height="10" viewBox="0 0 6 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 9L5 5L1 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    </a>

                    <ul class="app-sidebar-submenu">
                        <li class="app-sidebar-menu-item has-dropdown">
                            <a href="javascript:void(0);" class="menu-link d-flex align-items-center {{ request()->routeIs('banner.*') ? 'open' : '' }}">
                                <span class="menu-title flex-grow-1">Banner</span>
                            </a>
                            <ul class="app-sidebar-submenu">
                                <li class="app-sidebar-menu-item">
                                    <a href="{{ route('banner.index') }}"
                                        class="menu-link d-flex align-items-center {{ request()->routeIs('banner.index') ? 'active-menu' : '' }}">
                                        <span class="menu-title flex-grow-1">Banner List</span>
                                    </a>
                                </li>
                                <li class="app-sidebar-menu-item">
                                    <a href="{{ route('banner.create') }}"
                                        class="menu-link d-flex align-items-center {{ request()->routeIs('banner.create') ? 'active-menu' : '' }}{{ request()->routeIs('banner.edit') ? 'active-menu' : '' }}">
                                        <span class="menu-title flex-grow-1">Add Banner</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="app-sidebar-menu-item has-dropdown">
                            <a href="javascript:void(0);" class="menu-link d-flex align-items-center {{ request()->routeIs('pages.*') ? 'open' : '' }}">
                                <span class="menu-title flex-grow-1">All Page Content</span>
                            </a>
                            <ul class="app-sidebar-submenu">
                                <li class="app-sidebar-menu-item">
                                    <a href="{{ route('pages.index') }}"
                                        class="menu-link d-flex align-items-center {{ request()->routeIs('pages.*') ? 'active-menu' : '' }}">
                                        <span class="menu-title flex-grow-1">Content List</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>



                <li class="app-sidebar-menu-heading">
                    <span>
                        <span class="app-sidebar-menu-heading-line"></span>
                        SUPPORT
                    </span>
                </li>
                <li class="app-sidebar-menu-item">
                    <a href="{{ route('contact-messages.index') }}"
                        class="menu-link d-flex align-items-center {{ request()->routeIs('contact-messages.*') ? 'active-menu' : '' }}">
                        <span class="menu-icon flex-shrink-0">
                            <i class="fa fa-envelope"></i>
                        </span>
                        <span class="menu-title flex-grow-1">
                            Contact Messages
                        </span>
                    </a>
                </li>

                <li class="app-sidebar-menu-heading">
                    <span>
                        <span class="app-sidebar-menu-heading-line"></span>
                        PAGES
                    </span>
                </li>
                <li class="app-sidebar-menu-item has-dropdown">
                    <a href="javascript:void(0);" class="menu-link d-flex align-items-center {{ (request()->routeIs('grocery_cats.*') || request()->routeIs('grocery-sub-category.*') || request()->routeIs('grocery.*')) ? 'open' : '' }}">
                        <span class="menu-icon flex-shrink-0">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 7L12 2L21 7L12 12L3 7Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                <path d="M3 7V17L12 22L21 17V7" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                <path d="M12 12V22" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span class="menu-title flex-grow-1">
                            Products
                        </span>
                        <span class="menu-arrow flex-shrink-0 d-flex align-items-center justify-content-center">
                            <svg width="6" height="10" viewBox="0 0 6 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 9L5 5L1 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    </a>

                    <ul class="app-sidebar-submenu">
                        <li class="app-sidebar-menu-item has-dropdown">
                            <a href="javascript:void(0);" class="menu-link d-flex align-items-center {{ request()->routeIs('grocery_cats.*') ? 'open' : '' }}">
                                <span class="menu-title flex-grow-1">Category</span>
                            </a>
                            <ul class="app-sidebar-submenu">
                                <li class="app-sidebar-menu-item">
                                    <a href="{{ route('grocery_cats.index') }}"
                                        class="menu-link d-flex align-items-center {{ request()->routeIs('grocery_cats.index') ? 'active-menu' : '' }}">
                                        <span class="menu-title flex-grow-1">Category List</span>
                                    </a>
                                </li>
                                <li class="app-sidebar-menu-item">
                                    <a href="{{ route('grocery_cats.create') }}"
                                        class="menu-link d-flex align-items-center {{ request()->routeIs('grocery_cats.create') ? 'active-menu' : '' }}{{ request()->routeIs('grocery_cats.edit') ? 'active-menu' : '' }}">
                                        <span class="menu-title flex-grow-1">Add Category</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="app-sidebar-menu-item has-dropdown">
                            <a href="javascript:void(0);" class="menu-link d-flex align-items-center {{ request()->routeIs('grocery-sub-category.*') ? 'open' : '' }}">
                                <span class="menu-title flex-grow-1">Sub-Category</span>
                            </a>
                            <ul class="app-sidebar-submenu">
                                <li class="app-sidebar-menu-item">
                                    <a href="{{ route('grocery-sub-category.index') }}"
                                        class="menu-link d-flex align-items-center {{ request()->routeIs('grocery-sub-category.index') ? 'active-menu' : '' }}">
                                        <span class="menu-title flex-grow-1">Sub Category List</span>
                                    </a>
                                </li>
                                <li class="app-sidebar-menu-item">
                                    <a href="{{ route('grocery-sub-category.create') }}"
                                        class="menu-link d-flex align-items-center {{ request()->routeIs('grocery-sub-category.create') ? 'active-menu' : '' }}{{ request()->routeIs('grocery-sub-category.edit') ? 'active-menu' : '' }}">
                                        <span class="menu-title flex-grow-1">Add Sub Category</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="app-sidebar-menu-item">
                            <a href="{{ route('grocery.index') }}"
                            class="menu-link d-flex align-items-center {{ request()->routeIs('grocery.*') ? 'active-menu' : '' }}">
                                <span class="menu-title flex-grow-1">Product Inventory</span>
                            </a>
                        </li>
                        <li class="app-sidebar-menu-item">
                            <a href="{{ route('product-offers.index') }}"
                            class="menu-link d-flex align-items-center {{ request()->routeIs('product-offers.*') ? 'active-menu' : '' }}">
                                <span class="menu-title flex-grow-1">Product Offers</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="app-sidebar-menu-item has-dropdown">
                    <a href="javascript:void(0);" class="menu-link d-flex align-items-center {{ (request()->routeIs('vendors.restaurant') || request()->routeIs('vendors.grocery') || request()->routeIs('vendors.show')) ? 'open' : '' }}">
                        <span class="menu-icon flex-shrink-0">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 9L5 3H19L21 9" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                <path d="M3 9H21V20H3V9Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                <path d="M9 20V14H15V20" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span class="menu-title flex-grow-1">
                            All Vendors
                        </span>
                        <span class="menu-arrow flex-shrink-0 d-flex align-items-center justify-content-center">
                            <svg width="6" height="10" viewBox="0 0 6 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 9L5 5L1 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    </a>
                    <ul class="app-sidebar-submenu">
                        <li class="app-sidebar-menu-item">
                            <a href="{{ route('vendors.restaurant') }}"
                            class="menu-link d-flex align-items-center {{ (request()->routeIs('vendors.restaurant') || (request()->routeIs('vendors.show') && request()->route('type') == 'Restaurant')) ? 'active-menu' : '' }}">
                                <span class="menu-title flex-grow-1">Restaurant Vendors</span>
                            </a>
                        </li>
                        <li class="app-sidebar-menu-item">
                            <a href="{{ route('vendors.grocery') }}"
                            class="menu-link d-flex align-items-center {{ (request()->routeIs('vendors.grocery') || (request()->routeIs('vendors.show') && request()->route('type') == 'Grocery')) ? 'active-menu' : '' }}">
                                <span class="menu-title flex-grow-1">Grocery Vendors</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="app-sidebar-menu-item">
                    <a href="{{ route('customers.index') }}"
                        class="menu-link d-flex align-items-center {{ request()->routeIs('customers.*') ? 'active-menu' : '' }}">
                        <span class="menu-icon flex-shrink-0">
                            <i class="fa fa-users"></i>
                        </span>
                        <span class="menu-title flex-grow-1">
                            Customer
                        </span>
                    </a>
                </li>

                <li class="app-sidebar-menu-item has-dropdown">
                    <a href="javascript:void(0);" class="menu-link d-flex align-items-center {{ request()->routeIs('orders.*') ? 'open' : '' }}">
                        <span class="menu-icon flex-shrink-0">
                            <i class="fa fa-shopping-cart"></i>
                        </span>
                        <span class="menu-title flex-grow-1">
                            Orders
                        </span>
                        <span class="menu-arrow flex-shrink-0 d-flex align-items-center justify-content-center">
                            <svg width="6" height="10" viewBox="0 0 6 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 9L5 5L1 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    </a>
                    <ul class="app-sidebar-submenu">
                        <li class="app-sidebar-menu-item">
                            <a href="{{ route('orders.index', ['type' => 'ecommerce']) }}"
                            class="menu-link d-flex align-items-center {{ (request()->routeIs('orders.index') && request()->route('type') == 'ecommerce') ? 'active-menu' : '' }}">
                                <span class="menu-title flex-grow-1">Product Orders</span>
                            </a>
                        </li>
                        <li class="app-sidebar-menu-item">
                            <a href="{{ route('orders.index', ['type' => 'food']) }}"
                            class="menu-link d-flex align-items-center {{ (request()->routeIs('orders.index') && request()->route('type') == 'food') ? 'active-menu' : '' }}">
                                <span class="menu-title flex-grow-1">Food Orders</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="app-sidebar-menu-heading">
                    <span>
                        <span class="app-sidebar-menu-heading-line"></span>
                        DELIVERY BOY SETTING
                    </span>
                </li>
                <li class="app-sidebar-menu-item">
                    <a href="{{ route('deliveryboys.index') }}"
                        class="menu-link d-flex align-items-center {{ request()->routeIs('deliveryboys.*') ? 'active-menu' : '' }}">
                        <span class="menu-icon flex-shrink-0">
                            <i class="fa fa-motorcycle"></i>
                        </span>
                        <span class="menu-title flex-grow-1">
                            Delivery Boy
                        </span>
                    </a>
                </li>
                <li class="app-sidebar-menu-item">
                    <a href="{{ route('delivery-payout.index', ['type' => 'Product']) }}"
                        class="menu-link d-flex align-items-center {{ (request()->routeIs('delivery-payout.*') && request()->route('type') == 'Product') ? 'active-menu' : '' }}">
                        <span class="menu-icon flex-shrink-0">
                            <i class="fa fa-money-bill-transfer"></i>
                        </span>
                        <span class="menu-title flex-grow-1">
                            Product Payouts
                        </span>
                    </a>
                </li>
                <li class="app-sidebar-menu-item">
                    <a href="{{ route('delivery-payout.index', ['type' => 'Food']) }}"
                        class="menu-link d-flex align-items-center {{ (request()->routeIs('delivery-payout.*') && request()->route('type') == 'Food') ? 'active-menu' : '' }}">
                        <span class="menu-icon flex-shrink-0">
                            <i class="fa fa-money-bill-transfer"></i>
                        </span>
                        <span class="menu-title flex-grow-1">
                            Food Payouts
                        </span>
                    </a>
                </li>
                
                <li class="app-sidebar-menu-item">
                    <a href="{{ route('admin.payouts.index') }}"
                        class="menu-link d-flex align-items-center {{ request()->routeIs('admin.payouts.*') ? 'active-menu' : '' }}">
                        <span class="menu-icon flex-shrink-0">
                            <i class="fa fa-hand-holding-dollar"></i>
                        </span>
                        <span class="menu-title flex-grow-1">
                            Driver Payouts
                        </span>
                    </a>
                </li>

                <li class="app-sidebar-menu-item">
                    <a href="{{ route('admin.vendor-payouts.index') }}"
                        class="menu-link d-flex align-items-center {{ request()->routeIs('admin.vendor-payouts.*') ? 'active-menu' : '' }}">
                        <span class="menu-icon flex-shrink-0">
                            <i class="fa fa-money-bill-transfer"></i>
                        </span>
                        <span class="menu-title flex-grow-1">
                            Vendor Payouts
                        </span>
                    </a>
                </li>

                <li class="app-sidebar-menu-heading">
                    <span>
                        <span class="app-sidebar-menu-heading-line"></span>
                        DELIVERY CHARGES SETTING
                    </span>
                </li>
                <li class="app-sidebar-menu-item">
                    <a href="{{ route('delivery-fee-slabs.index', ['type' => 'Product']) }}"
                        class="menu-link d-flex align-items-center {{ (request()->routeIs('delivery-fee-slabs.*') && request()->route('type') == 'Product') ? 'active-menu' : '' }}">
                        <span class="menu-icon flex-shrink-0">
                            <i class="fa fa-truck-fast"></i>
                        </span>
                        <span class="menu-title flex-grow-1">
                            Product Fee Slabs
                        </span>
                    </a>
                </li>
                <li class="app-sidebar-menu-item">
                    <a href="{{ route('delivery-fee-slabs.index', ['type' => 'Food']) }}"
                        class="menu-link d-flex align-items-center {{ (request()->routeIs('delivery-fee-slabs.*') && request()->route('type') == 'Food') ? 'active-menu' : '' }}">
                        <span class="menu-icon flex-shrink-0">
                            <i class="fa fa-truck-fast"></i>
                        </span>
                        <span class="menu-title flex-grow-1">
                            Food Fee Slabs
                        </span>
                    </a>
                </li>
                <li class="app-sidebar-menu-item">
                    <a href="{{ route('pincode.index') }}"
                        class="menu-link d-flex align-items-center {{ request()->routeIs('pincode.*') ? 'active-menu' : '' }}">
                        <span class="menu-icon flex-shrink-0">
                            <i class="fa fa-map-location-dot"></i>
                        </span>
                        <span class="menu-title flex-grow-1">
                            Pincode Management
                        </span>
                    </a>
                </li>
                <li class="app-sidebar-menu-heading">
                    <span>
                        <span class="app-sidebar-menu-heading-line"></span>
                        FOOD MANAGEMENT
                    </span>
                </li>
                <li class="app-sidebar-menu-item has-dropdown">
                    <a href="javascript:void(0);" class="menu-link d-flex align-items-center {{ (request()->routeIs('food-menu.*') || request()->routeIs('food-item.*')) ? 'open' : '' }}">
                        <span class="menu-icon flex-shrink-0">
                            <i class="fa fa-cutlery"></i>
                        </span>
                        <span class="menu-title flex-grow-1">
                            Food
                        </span>
                        <span class="menu-arrow flex-shrink-0 d-flex align-items-center justify-content-center">
                            <svg width="6" height="10" viewBox="0 0 6 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 9L5 5L1 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    </a>
                    <ul class="app-sidebar-submenu">
                        <li class="app-sidebar-menu-item">
                            <a href="{{ route('food-menu.index') }}"
                                class="menu-link d-flex align-items-center {{ request()->routeIs('food-menu.*') ? 'active-menu' : '' }}">
                                <span class="menu-title flex-grow-1">Food Menu</span>
                            </a>
                        </li>
                        <li class="app-sidebar-menu-item">
                            <a href="{{ route('food-item.index') }}"
                                class="menu-link d-flex align-items-center {{ request()->routeIs('food-item.*') ? 'active-menu' : '' }}">
                                <span class="menu-title flex-grow-1">Food Items</span>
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
                    <h6 class="mb-0">{{ Auth::guard('admin')->user()->name }}</h6>
                </div>
            </div>
            <div class="">
                <button class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                    <svg width="11" height="15" viewBox="0 0 11 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0.75 5.351L5.24 0.861002C5.2736 0.825912 5.31396 0.797988 5.35865 0.778911C5.40333 0.759835 5.45141 0.75 5.5 0.75C5.54859 0.75 5.59667 0.759835 5.64135 0.778911C5.68604 0.797988 5.7264 0.825912 5.76 0.861002L10.25 5.351" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M0.75 9.151L5.24 13.641C5.2736 13.6761 5.31396 13.704 5.35865 13.7231C5.40333 13.7422 5.45141 13.752 5.5 13.752C5.54859 13.752 5.59667 13.7422 5.64135 13.7231C5.68604 13.704 5.7264 13.6761 5.76 13.641L10.25 9.151" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="user-profile.html">Profile</a></li>
                    <li><a class="dropdown-item" href="user-settings.html">Settings</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <a class="dropdown-item" href="javascript:void(0);" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Logout
                        </a>
                        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@if (session('success')) <div id="success-message" style="display: none;">{{ session('success') }}</div> @endif
@if (session('error')) <div id="error-message" style="display: none;">{{ session('error') }}</div> @endif
