<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | MarketFlow Vendor</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('assets/css/vendor.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/vendor-responsive.css') }}">

    @yield('styles')
</head>

<body>

    @include('components.vendor.sidebar')

    <main class="vendor-main">

        @include('components.vendor.navbar')

        @yield('content')

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')

</body>
</html>