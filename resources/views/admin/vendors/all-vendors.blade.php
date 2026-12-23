
@extends('layouts.admin')

@section('title', 'All Vendors')

@section('content')

<div class="container-fluid">

    <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Vendor Management</h3>
            <p class="text-muted mb-0">Manage all registered marketplace vendors.</p>
        </div>

        <span class="badge bg-dark fs-6 p-2">
            Total Vendors: {{ $vendors->count() }}
        </span>
    </div>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- ERROR MESSAGE -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- VENDOR TABLE CARD -->
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-dark text-white py-3">
            <h5 class="mb-0">All Registered Vendors</h5>
        </div>

        <div class="card-body p-0">

            @if($vendors->isEmpty())

                <div class="text-center py-5">
                    <i class="bi bi-shop fs-1 text-muted"></i>
                    <h5 class="mt-3">No Vendors Found</h5>
                    <p class="text-muted mb-0">
                        No vendors have registered yet.
                    </p>
                </div>

            @else

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">#</th>
                                <th>Vendor / Owner</th>
                                <th>Business Name</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>Business Address</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($vendors as $vendor)

                                <tr>

                                    <td class="ps-3">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        <strong>
                                            {{ $vendor->user->name }}
                                        </strong>
                                    </td>

                                    <td>
                                        {{ $vendor->business_name }}
                                    </td>

                                    <td>
                                        {{ $vendor->user->email }}
                                    </td>

                                    <td>
                                        {{ $vendor->user->mobile }}
                                    </td>

                                    <td>
                                        {{ $vendor->business_address }}
                                    </td>

                                    <td>

                                        @if($vendor->user->vendor_status == 'approved')

                                            <span class="badge bg-success">
                                                Approved
                                            </span>

                                        @elseif($vendor->user->vendor_status == 'pending')

                                            <span class="badge bg-warning text-dark">
                                                Pending
                                            </span>

                                        @elseif($vendor->user->vendor_status == 'rejected')

                                            <span class="badge bg-danger">
                                                Rejected
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection
