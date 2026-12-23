@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    <div class="admin-content">

        <h2>Dashboard Overview</h2>
        <p>Manage your marketplace from one place.</p>

        <div class="row g-4 mt-3">

            <!-- Total Customers -->
            <div class="col-md-6 col-xl-3">
                <div class="dashboard-card">
                    <div class="dashboard-card-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h6>Total Customers</h6>
                    <h3>{{ $totalCustomers }}</h3>
                </div>
            </div>

        <!-- Total Vendors -->
<div class="col-md-6 col-xl-3">

    <a href="{{ route('admin.vendors.index') }}"
       class="dashboard-card d-block text-decoration-none">

        <div class="dashboard-card-icon">
            <i class="bi bi-shop"></i>
        </div>

        <h6>Total Vendors</h6>
        <h3>{{ $totalVendors }}</h3>

    </a>

</div>

            
            <!-- Pending Vendors -->
<div class="col-md-6 col-xl-3">

    <a href="{{ route('admin.vendors.pending') }}"
       class="dashboard-card d-block text-decoration-none">

        <div class="dashboard-card-icon">
            <i class="bi bi-person-check-fill"></i>
        </div>

        <h6>Pending Approvals</h6>
        <h3>{{ $pendingVendors }}</h3>

    </a>

</div>


<!-- Rejected Vendors -->
<div class="col-md-6 col-xl-3">

    <a href="{{ route('admin.vendors.rejected') }}"
       class="dashboard-card d-block text-decoration-none">

        <div class="dashboard-card-icon">
            <i class="bi bi-person-x-fill"></i>
        </div>

        <h6>Rejected Vendors</h6>
        <h3>{{ $rejectedVendors }}</h3>

    </a>

</div>


            <!-- Total Products -->
            <div class="col-md-6 col-xl-3">
                <div class="dashboard-card">
                    <div class="dashboard-card-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <h6>Total Products</h6>
                    <h3>250</h3>
                </div>
            </div>

        </div>

    </div>




    <!-- RECENT ORDERS -->
<div class="recent-orders">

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
                    <td>04 Dec 2026</td>
                    <td>₹2,500</td>
                    <td><span class="payment-paid">Paid</span></td>
                    <td><span class="order-delivered">Delivered</span></td>
                </tr>

                <tr>
                    <td>#MF1002</td>
                    <td>Priya Patil</td>
                    <td>04 Dec 2026</td>
                    <td>₹1,800</td>
                    <td><span class="payment-pending">Pending</span></td>
                    <td><span class="order-processing">Processing</span></td>
                </tr>

                <tr>
                    <td>#MF1003</td>
                    <td>Amit Verma</td>
                    <td>03 Dec 2026</td>
                    <td>₹3,200</td>
                    <td><span class="payment-paid">Paid</span></td>
                    <td><span class="order-delivered">Delivered</span></td>
                </tr>
            </tbody>

        </table>
    </div>

</div>

@endsection