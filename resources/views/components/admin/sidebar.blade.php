
<!-- ADMIN SIDEBAR -->
<aside class="admin-sidebar">

    <!-- LOGO -->
    <div class="admin-logo">
        <a href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('assets/images/marketflow-logo.png') }}" alt="MarketFlow">
        </a>
        <p>ADMIN PANEL</p>
    </div>

    <!-- SIDEBAR MENU -->
    <ul class="sidebar-menu">

        <!-- DASHBOARD -->
        <li>
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
        </li>
<!-- CUSTOMERS -->
<li>
    <a href="{{ route('admin.customers.index') }}"
       class="{{ request()->routeIs('admin.customers.index') ? 'active' : '' }}">

        <i class="bi bi-people-fill"></i>
        <span>Customers</span>

    </a>
</li>
        <!-- VENDOR MANAGEMENT DROPDOWN -->
        <li class="vendor-menu">

            <details {{ request()->routeIs('admin.vendors.*') ? 'open' : '' }}>

                <summary>
                    <i class="bi bi-shop"></i>
                    <span>Vendors</span>
                    <i class="bi bi-chevron-down dropdown-arrow"></i>
                </summary>

                <ul class="vendor-submenu">

                    <li>
                        <a href="{{ route('admin.vendors.index') }}"
                           class="{{ request()->routeIs('admin.vendors.index') ? 'active' : '' }}">
                            All Vendors
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.vendors.pending') }}"
                           class="{{ request()->routeIs('admin.vendors.pending') ? 'active' : '' }}">
                            Pending Vendors
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.vendors.approved') }}"
                           class="{{ request()->routeIs('admin.vendors.approved') ? 'active' : '' }}">
                            Approved Vendors
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.vendors.rejected') }}"
                           class="{{ request()->routeIs('admin.vendors.rejected') ? 'active' : '' }}">
                            Rejected Vendors
                        </a>
                    </li>

                </ul>

            </details>

        </li>

        <!-- PRODUCTS -->
        <li>
            <a href="#">
                <i class="bi bi-box-seam"></i>
                <span>Products</span>
            </a>
        </li>

        <!-- ORDERS -->
        <li>
            <a href="#">
                <i class="bi bi-cart-fill"></i>
                <span>Orders</span>
            </a>
        </li>

        <!-- PAYMENTS -->
        <li>
            <a href="#">
                <i class="bi bi-credit-card-fill"></i>
                <span>Payments</span>
            </a>
        </li>

        <!-- CATEGORIES -->
        <li>
            <a href="#">
                <i class="bi bi-grid-fill"></i>
                <span>Categories</span>
            </a>
        </li>

        <!-- SETTINGS -->
        <li>
            <a href="#">
                <i class="bi bi-gear-fill"></i>
                <span>Settings</span>
            </a>
        </li>

    </ul>

    <!-- LOGOUT -->
    <div class="sidebar-logout">

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit">
                <i class="bi bi-box-arrow-left"></i>
                <span>Logout</span>
            </button>

        </form>

    </div>

</aside>
