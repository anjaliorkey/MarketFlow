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

        <li>
            <a href="{{ route('admin.dashboard') }}" class="active">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li>
            <a href="#">
                <i class="bi bi-people-fill"></i>
                <span>Customers</span>
            </a>
        </li>

        <li>
            <a href="#">
                <i class="bi bi-shop"></i>
                <span>Vendors</span>
            </a>
        </li>

        <li>
            <a href="#">
                <i class="bi bi-box-seam"></i>
                <span>Products</span>
            </a>
        </li>

        <li>
            <a href="#">
                <i class="bi bi-cart-fill"></i>
                <span>Orders</span>
            </a>
        </li>

        <li>
            <a href="#">
                <i class="bi bi-credit-card-fill"></i>
                <span>Payments</span>
            </a>
        </li>

        <li>
            <a href="#">
                <i class="bi bi-grid-fill"></i>
                <span>Categories</span>
            </a>
        </li>

        <li>
            <a href="#">
                <i class="bi bi-gear-fill"></i>
                <span>Settings</span>
            </a>
        </li>

    </ul>

    <!-- LOGOUT -->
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