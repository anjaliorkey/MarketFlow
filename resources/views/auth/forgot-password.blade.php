@extends('layouts.auth')

@section('title', 'Forgot Password | MarketFlow')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/commom-login.css') }}">
@endsection

@section('content')

<div class="login-page">

    <div class="login-card">

        <!-- LOGO -->
        <div class="login-logo">
            <a href="{{ url('/') }}">
                <img src="{{ asset('assets/images/marketflow-logo.png') }}"
                     alt="MarketFlow Logo">
            </a>

            <p>Your Marketplace, Your Choice</p>
        </div>

        <!-- HEADING -->
        <div class="login-heading">
            <h2>Forgot Password?</h2>
            <p>Enter your registered email to receive a password reset link.</p>
        </div>

        {{-- Success Message --}}
@if (session('status'))
    <div class="alert alert-success">
        {{ session('status') }}
    </div>
@endif

{{-- Error Message --}}
@if ($errors->has('email'))
    <div class="alert alert-danger">
        {{ $errors->first('email') }}
    </div>
@endif

        <div class="container" style="max-width: 420px;">

            <form action="{{ route('password.email') }}" method="POST">

                @csrf

                <div class="form-group">

                    <label for="email">Email Address</label>

                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="Enter your registered email">

                    @error('email')
                        <span class="error-text">{{ $message }}</span>
                    @enderror

                </div>

                <button type="submit" class="login-btn">
                    Send Reset Link
                </button>

            </form>

        </div>

        <!-- BACK TO LOGIN -->
        <div class="login-login">
            <a href="{{ route('auth.common-login') }}">
                Back to Login
            </a>
        </div>

    </div>

</div>

@endsection