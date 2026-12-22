
@extends('layouts.admin')

@section('title', 'Pending Vendor Applications')

@section('content')

<div class="container-fluid">

    <h3 class="mb-4">Pending Vendor Applications</h3>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($vendors->isEmpty())

        <div class="alert alert-info">
            No pending vendor applications found.
        </div>

    @else

        <div class="table-responsive">
            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Business Name</th>
                        <th>Owner Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Business Address</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($vendors as $vendor)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $vendor->business_name }}</td>
                            <td>{{ $vendor->user->name }}</td>
                            <td>{{ $vendor->user->email }}</td>
                            <td>{{ $vendor->user->mobile }}</td>
                            <td>{{ $vendor->business_address }}</td>

                            <td>
                                {{-- Approve Form --}}
                                <form action="{{ route('admin.vendors.approve', $vendor->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf

                                    <button type="submit"
                                            class="btn btn-success btn-sm">
                                        Approve
                                    </button>
                                </form>

                                {{-- Reject Form --}}
                                <form action="{{ route('admin.vendors.reject', $vendor->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        Reject
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    @endif

</div>

@endsection
