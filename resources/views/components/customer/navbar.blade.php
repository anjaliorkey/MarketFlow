
<div class="container-fluid">

    <!-- TOP INFORMATION BAR -->
    <div class="top-bar">
        <div class="row text-center align-items-center">

            <div class="col-md-3">
                🚚 Free Shipping on Orders Above ₹999
            </div>

            <div class="col-md-3">
                🏷️ Easy Returns
            </div>

            <div class="col-md-3">
                🛡️ Secure Payments
            </div>

            <div class="col-md-3">
                👋 Welcome to MarketFlow!
            </div>

        </div>
    </div>


    <!-- MAIN HEADER -->
    <header class="customer-header">

        <nav class="navbar navbar-expand-lg navbar-dark">

            <div class="row align-items-center w-100">

                <!-- 4 COLUMNS: LOGO -->
                <div class="col-lg-4 col-8">

                    <a class="navbar-brand market-brand"
                       href="{{ route('customer.home') }}">

                        <img src="{{ asset('assets/images/marketflow-logo.png') }}"
                             alt="MarketFlow Logo"
                             class="market-logo">

                        <div class="market-brand-text">

                            <span class="market-brand-name">
                                <span class="market-white">Market</span><span class="market-gold">Flow</span>
                            </span>

                            <span class="market-tagline">
                                Your Marketplace, Your Choice
                            </span>

                        </div>

                    </a>

                </div>


                <!-- MOBILE TOGGLE -->
                <div class="col-4 d-lg-none text-end">

                    <button class="navbar-toggler"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#customerNavbar"
                            aria-controls="customerNavbar"
                            aria-expanded="false"
                            aria-label="Toggle navigation">

                        <span class="navbar-toggler-icon"></span>

                    </button>

                </div>


                <!-- 5 COLUMNS: MENU + SEARCH -->
                <div class="col-lg-5">

                    <div class="collapse navbar-collapse d-flex flex-column align-items-stretch"
                         id="customerNavbar">

                        <!-- NAVIGATION MENU -->
                        <nav class="w-100">

                            <ul class="navbar-nav flex-row justify-content-start flex-wrap w-100 mb-2">

                                <li class="nav-item">
                                    <a class="nav-link active"
                                       href="{{ route('customer.home') }}">

                                        <i class="bi bi-house-door-fill"></i>
                                        Home

                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" href="#">

                                        Categories
                                        <i class="bi bi-chevron-down"></i>

                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" href="#">

                                        Deals
                                        <i class="bi bi-chevron-down"></i>

                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" href="#">
                                        About Us
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" href="#">
                                        Contact
                                    </a>
                                </li>

                            </ul>

                        </nav>


                        <!-- SEARCH BAR -->
                        <form class="d-flex w-100 search" role="search">

                            <input class="form-control"
                                   type="search"
                                   placeholder="Search products..."
                                   aria-label="Search products">

                            <button class="btn btn-warning ms-2"
                                    type="submit">

                                Search

                            </button>

                        </form>

                    </div>

                </div>


                <!-- 3 COLUMNS: CUSTOMER ACTIONS -->
                
<!-- 3 COLUMNS: CUSTOMER ACTIONS -->
<div class="col-lg-3">

    <div class="d-flex justify-content-lg-end justify-content-center align-items-center gap-3 mt-3 mt-lg-0 flex-wrap">

        <a href="#" class="text-white text-decoration-none">
            <i class="bi bi-heart"></i>
            Wishlist
        </a>

        <a href="#" class="text-white text-decoration-none">
            <i class="bi bi-cart3"></i>
            Cart
        </a>

        @auth

            <!-- LOGOUT -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-outline-warning btn-sm">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </button>
            </form>

        @else

            <!-- LOGIN -->
            <a href="{{ route('auth.common-login') }}"
               class="btn btn-outline-warning btn-sm">
                Login
            </a>

            <!-- REGISTER -->
            <a href="{{ route('auth.customer-register') }}"
               class="btn btn-warning btn-sm">
                Register
            </a>

        @endauth

    </div>

</div>


            </div>

        </nav>

    </header>

</div>
