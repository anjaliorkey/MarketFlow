<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MarketFlow - Welcome</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('assets/css/welcome.css') }}">
</head>
<body>

    <!-- Header -->
  <nav class="navbar">
        <div class="container">
            <a href="#" class="brand">
                MF 🛒 <span>MarketFlow</span>
            </a>
            <span class="text-warning d-none d-md-block">
                Your Marketplace, Your Choice
            </span>
        </div>
    </nav>

    <!-- Welcome Section -->
<section class="welcome-section">
        <div class="container text-center">

            <h1 class="welcome-title">
                Welcome to <span class="gold-text">MarketFlow!</span>
            </h1>

            <p class="text-secondary fs-5 mt-3 mb-5">
                Discover products. Shop with ease. Grow your business.
            </p>

            <!-- Three Options -->
            <div class="row g-4 justify-content-center">

                <!-- Customer -->
                <div class="col-md-4">
                    <div class="option-card">
                        <div class="option-icon">🛍️</div>
                        <h4>Shop with Us</h4>
                        <p class="text-secondary">
                            Explore amazing products from multiple vendors.
                        </p>
                        <a href="{{ route('customer.home') }}" class="btn btn-gold">
                            Continue Shopping
                        </a>
                    </div>
                </div>

                <!-- Vendor -->
                <div class="col-md-4">
                    <div class="option-card">
                        <div class="option-icon">🏪</div>
                        <h4>Sell with Us</h4>
                        <p class="text-secondary">
                            Start your own business and sell products on MarketFlow.
                        </p>
                        <a href="#" class="btn btn-dark-outline">
                            Become a Seller
                        </a>
                    </div>
                </div>
                <!-- Login -->
                <div class="col-md-4">
                    <div class="option-card">
                        <div class="option-icon">🔐</div>
                        <h4>Welcome Back!</h4>
                        <p class="text-secondary">
                            Already have an account? Login to continue.
                        </p>
                        <a href="{{ route('auth.common-login') }}" class="btn btn-gold">
                            Login
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- Three Options -->

    <!-- Footer -->
     <footer>
        <p class="mb-0">
            © 2026 MarketFlow. All Rights Reserved.
        </p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    <script src="{{ asset('assets/js/welcome.js') }}"></script>
</body>
</html>