
@extends('layouts.auth')

@section('title', 'Reset Password | MarketFlow')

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
            <h2>Reset Password</h2>
            <p>Enter your new password below.</p>
        </div>

        <div class="container" style="max-width: 420px;">

            <form action="{{ route('password.update') }}" method="POST">

                @csrf

                <!-- RESET TOKEN -->
                <input type="hidden" name="token" value="{{ $token }}">

                <!-- EMAIL -->
                <div class="form-group">
                    <label for="email">Email Address</label>

                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ request()->email }}"
                           required>
                </div>

                <!-- NEW PASSWORD -->
                <div class="form-group">
                    <label for="password">New Password</label>

                    <input type="password"
                           id="password"
                           name="password"
                           placeholder="Enter new password"
                           required>

                    @error('password')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <!-- CONFIRM PASSWORD -->
                <div class="form-group">
                    <label for="password_confirmation">Confirm Password</label>

                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           placeholder="Confirm new password"
                           required>
                </div>

                <button type="submit" class="login-btn">
                    Reset Password
                </button>

            </form>

        </div>

    </div>

</div>

@endsection
