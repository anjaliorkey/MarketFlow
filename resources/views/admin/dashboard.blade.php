
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="admin-content">

    <!-- DASHBOARD HEADER -->
    <div class="dashboard-header">
        <div>
            <h2>Dashboard Overview</h2>
            <p>Welcome back! Here's what's happening in your marketplace.</p>
        </div>
    </div>


    <!-- STATISTICS CARDS CONTAINER -->
    <div class="dashboard-section">

        <h4 class="dashboard-section-title">Marketplace Overview</h4>

        <div class="dashboard-stats-grid">

            <!-- Total Customers -->
            <a href="{{ route('admin.customers.index') }}" class="dashboard-card">
                <div class="dashboard-card-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h6>Total Customers</h6>
                <h3>{{ $totalCustomers }}</h3>
            </a>

            <!-- Total Vendors -->
            <a href="{{ route('admin.vendors.index') }}" class="dashboard-card">
                <div class="dashboard-card-icon">
                    <i class="bi bi-shop"></i>
                </div>
                <h6>Total Vendors</h6>
                <h3>{{ $totalVendors }}</h3>
            </a>

            <!-- Pending Vendors -->
            <a href="{{ route('admin.vendors.pending') }}" class="dashboard-card">
                <div class="dashboard-card-icon">
                    <i class="bi bi-person-check-fill"></i>
                </div>
                <h6>Pending Vendors</h6>
                <h3>{{ $pendingVendors }}</h3>
            </a>

            <!-- Rejected Vendors -->
            <a href="{{ route('admin.vendors.rejected') }}" class="dashboard-card">
                <div class="dashboard-card-icon">
                    <i class="bi bi-person-x-fill"></i>
                </div>
                <h6>Rejected Vendors</h6>
                <h3>{{ $rejectedVendors }}</h3>
            </a>

            <!-- Total Products -->
            <a href="#" class="dashboard-card">
                <div class="dashboard-card-icon">
                    <i class="bi bi-box-seam"></i>
                </div>
                <h6>Total Products</h6>
                <h3>250</h3>
            </a>

            <!-- Pending Products -->
            <a href="#" class="dashboard-card">
                <div class="dashboard-card-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <h6>Pending Products</h6>
                <h3>--</h3>
            </a>

            <!-- Total Orders -->
            <a href="#" class="dashboard-card">
                <div class="dashboard-card-icon">
                    <i class="bi bi-cart-check-fill"></i>
                </div>
                <h6>Total Orders</h6>
                <h3>--</h3>
            </a>

            <!-- Gross Sales -->
            <a href="#" class="dashboard-card">
                <div class="dashboard-card-icon">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <h6>Gross Sales</h6>
                <h3>₹--</h3>
            </a>

            <!-- Admin Commission -->
            <a href="#" class="dashboard-card">
                <div class="dashboard-card-icon">
                    <i class="bi bi-currency-rupee"></i>                                                                                            
                </div>
                <h6>Admin Commission</h6>
                <h3>₹--</h3>
            </a>

        </div>
    </div>


    


    <!-- ANALYTICS SECTION -->
    <div class="dashboard-section">

        <h4 class="dashboard-section-title">Analytics Overview</h4>

        <div class="row g-3">

            <!-- SALES ANALYTICS -->
            <div class="col-lg-7">
                <div class="dashboard-panel">
                    <h5>Sales Overview</h5>
                    <p class="text-muted">Sales performance will be displayed here.</p>

                    <div class="analytics-placeholder">
                        <i class="bi bi-bar-chart-line"></i>
                        <span>Sales Analytics Chart</span>
                    </div>
                </div>
            </div>

            <!-- ORDER OVERVIEW -->
            <div class="col-lg-5">
                <div class="dashboard-panel">
                    <h5>Order Overview</h5>
                    <p class="text-muted">Order status summary will be displayed here.</p>

                    <div class="analytics-placeholder">
                        <i class="bi bi-pie-chart"></i>
                        <span>Order Status Chart</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

<!-- RECENT ACTIVITY SECTION -->
<div class="dashboard-section">

    <div class="row g-3">

        <!-- RECENT ORDERS -->
        <div class="col-lg-7">
            <div class="dashboard-panel">

                <div class="section-heading">
                    <h4>Recent Orders</h4>
                    <a href="#">View All <i class="bi bi-arrow-right"></i></a>
                </div>

                <div class="table-responsive">
                    <table class="table admin-table">

                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Payment</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>#MF1001</td>
                                <td>Rahul Sharma</td>
                                <td>22 Dec 2026</td>
                                <td>₹2,500</td>
                                <td><span class="payment-paid">Paid</span></td>
                                <td><span class="order-delivered">Delivered</span></td>
                            </tr>

                            <tr>
                                <td>#MF1002</td>
                                <td>Priya Patil</td>
                                <td>22 Dec 2026</td>
                                <td>₹1,800</td>
                                <td><span class="payment-pending">Pending</span></td>
                                <td><span class="order-processing">Processing</span></td>
                            </tr>

                            <tr>
                                <td>#MF1003</td>
                                <td>Amit Verma</td>
                                <td>21 Dec 2026</td>
                                <td>₹3,200</td>
                                <td><span class="payment-paid">Paid</span></td>
                                <td><span class="order-delivered">Delivered</span></td>
                            </tr>

                            <tr>
                                <td>#MF1004</td>
                                <td>Neha Joshi</td>
                                <td>21 Dec 2026</td>
                                <td>₹950</td>
                                <td><span class="payment-paid">Paid</span></td>
                                <td><span class="order-processing">Processing</span></td>
                            </tr>

                            <tr>
                                <td>#MF1005</td>
                                <td>Vikas Deshmukh</td>
                                <td>20 Dec 2026</td>
                                <td>₹4,500</td>
                                <td><span class="payment-pending">Pending</span></td>
                                <td><span class="order-processing">Processing</span></td>
                            </tr>
                        </tbody>

                    </table>
                </div>

            </div>
        </div>


        <!-- RECENT VENDOR REGISTRATIONS -->
        <div class="col-lg-5">
            <div class="dashboard-panel">

                <div class="section-heading">
                    <h4>Recent Vendor Registrations</h4>
                    <a href="{{ route('admin.vendors.index') }}">
                        View All <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table admin-table">

                        <thead>
                            <tr>
                                <th>Vendor</th>
                                <th>Business</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        
<tbody>
    @forelse($recentVendors as $vendor)
        <tr>
            <td>{{ $vendor->name }}</td>

            <td>{{ $vendor->vendor->business_name ?? 'N/A' }}</td>

            <td>{{ $vendor->email }}</td>

            <td>{{ $vendor->created_at->format('d M Y') }}</td>

            <td>
                @if($vendor->vendor_status === 'approved')
                    <span class="payment-paid">Approved</span>
                @elseif($vendor->vendor_status === 'rejected')
                    <span class="payment-pending">Rejected</span>
                @else
                    <span class="payment-pending">Pending</span>
                @endif
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="text-center">
                No vendor registrations found.
            </td>
        </tr>
    @endforelse
</tbody>


                    </table>
                </div>

            </div>
        </div>

    </div>
</div>



<!-- MARKETPLACE ALERTS -->
<div class="dashboard-section">

    <h4 class="dashboard-section-title">Marketplace Alerts</h4>

    <div class="marketplace-alerts-grid">

        <!-- Pending Vendor Approvals -->
        <a href="{{ route('admin.vendors.pending') }}" class="alert-card">
            <div class="alert-card-icon">
                <i class="bi bi-person-exclamation"></i>
            </div>
            <div class="alert-card-info">
                <h6>Pending Vendor Approvals</h6>
                <h3>08</h3>
                <p>Vendors waiting for approval</p>
            </div>
            <i class="bi bi-arrow-right alert-arrow"></i>
        </a>

        <!-- Pending Product Approvals -->
        <a href="#" class="alert-card">
            <div class="alert-card-icon">
                <i class="bi bi-box-seam"></i>
            </div>
            <div class="alert-card-info">
                <h6>Pending Product Approvals</h6>
                <h3>12</h3>
                <p>Products waiting for review</p>
            </div>
            <i class="bi bi-arrow-right alert-arrow"></i>
        </a>

        <!-- Low Stock Products -->
        <a href="#" class="alert-card">
            <div class="alert-card-icon">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <div class="alert-card-info">
                <h6>Low Stock Products</h6>
                <h3>05</h3>
                <p>Products running low on stock</p>
            </div>
            <i class="bi bi-arrow-right alert-arrow"></i>
        </a>

        <!-- Payment Issues -->
        <a href="#" class="alert-card">
            <div class="alert-card-icon">
                <i class="bi bi-credit-card"></i>
            </div>
            <div class="alert-card-info">
                <h6>Payment Issues</h6>
                <h3>03</h3>
                <p>Payments need attention</p>
            </div>
            <i class="bi bi-arrow-right alert-arrow"></i>
        </a>

    </div>
</div>


</div>

@endsection
