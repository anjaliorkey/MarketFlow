```blade
<header class="vendor-navbar">

    <!-- LEFT SECTION -->
    <div class="vendor-navbar-left">
        <h4>Dashboard</h4>
        <p>Welcome to MarketFlow Vendor Panel</p>
    </div>

    <!-- RIGHT SECTION -->
    <div class="vendor-navbar-right">

        <!-- Notification -->
        <a href="#" class="vendor-notification">
            <i class="bi bi-bell-fill"></i>
            <span class="vendor-notification-count">0</span>
        </a>

        <!-- Vendor Profile -->
        <div class="vendor-profile">

            <div class="vendor-avatar">
                <i class="bi bi-person-fill"></i>
            </div>

            <div class="vendor-info">
                <h6>{{ auth()->user()->name }}</h6>

                <span>
                    {{ auth()->user()->vendor?->business_name ?? 'Store Owner' }}
                </span>
            </div>

        </div>

        <!-- Logout Button -->
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="vendor-logout-btn">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </button>
        </form>

    </div>

</header>
```