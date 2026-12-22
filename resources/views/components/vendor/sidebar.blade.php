<aside class="vendor-sidebar">

    <!-- VENDOR LOGO -->
    <div class="vendor-logo">

        <a href="{{ route('vendor.dashboard') }}">
            <img src="{{ asset('assets/images/marketflow-logo.png') }}" alt="MarketFlow">
        </a>

        <p>VENDOR PANEL</p>

    </div>

    <!-- SIDEBAR MENU -->
    <ul class="vendor-sidebar-menu">

        <li>
            <a href="{{ route('vendor.dashboard') }}" class="active">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li>
            <a href="#">
                <i class="bi bi-box-seam"></i>
                <span>My Products</span>
            </a>
        </li>

        <li>
            <a href="#">
                <i class="bi bi-cart-fill"></i>
                <span>My Orders</span>
            </a>
        </li>

        <li>
            <a href="#">
                <i class="bi bi-graph-up-arrow"></i>
                <span>Sales</span>
            </a>
        </li>

        <li>
            <a href="#">
                <i class="bi bi-wallet2"></i>
                <span>Earnings</span>
            </a>
        </li>

        <li>
            <a href="#">
                <i class="bi bi-person-circle"></i>
                <span>My Profile</span>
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