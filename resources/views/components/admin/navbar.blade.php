
<!-- ADMIN NAVBAR -->
<header class="admin-navbar">

    <!-- LEFT SIDE -->
    <div class="navbar-left">
        <h4>Dashboard</h4>
        <p>Welcome to MarketFlow Admin Panel</p>
    </div>

    <!-- RIGHT SIDE -->
    <div class="navbar-right">

        <!-- NOTIFICATION -->
        <a href="#" class="admin-notification">
            <i class="bi bi-bell-fill"></i>
            <span class="notification-count">0</span>
        </a>

        <!-- ADMIN PROFILE -->
        <div class="admin-profile">
            <div class="admin-avatar">
                <i class="bi bi-person-fill"></i>
            </div>

            <div class="admin-info">
                <h6>Admin</h6>
                <span>Administrator</span>
            </div>
        </div>

        <!-- LOGOUT -->
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="admin-logout">
                <i class="bi bi-box-arrow-right"></i>
                Logout
            </button>
        </form>

    </div>

</header>
