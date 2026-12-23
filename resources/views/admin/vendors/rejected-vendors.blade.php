
@extends('layouts.admin')

@section('title', 'Rejected Vendors')

@section('content')

<div class="container-fluid">

    <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Rejected Vendors</h3>
            <p class="text-muted mb-0">
                View all vendor applications rejected by admin.
            </p>
        </div>

        <span class="badge bg-danger fs-6 p-2">
            Rejected: {{ $vendors->count() }}
        </span>
    </div>

    <!-- VENDOR TABLE CARD -->
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-dark text-white py-3">
            <h5 class="mb-0">Rejected Vendor List</h5>
        </div>

        <div class="card-body p-0">

            @if($vendors->isEmpty())

                <div class="text-center py-5">
                    <i class="bi bi-person-x fs-1 text-muted"></i>

                    <h5 class="mt-3">No Rejected Vendors</h5>

                    <p class="text-muted mb-0">
                        There are currently no rejected vendor applications.
                    </p>
                </div>

            @else

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">#</th>
                                <th>Owner Name</th>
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
                                        <strong>{{ $vendor->user->name }}</strong>
                                    </td>

                                    <td>{{ $vendor->business_name }}</td>

                                    <td>{{ $vendor->user->email }}</td>

                                    <td>{{ $vendor->user->mobile }}</td>

                                    <td>{{ $vendor->business_address }}</td>

                                    <td>
                                        <span class="badge bg-danger">
                                            Rejected
                                        </span>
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
