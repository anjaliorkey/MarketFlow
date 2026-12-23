
@extends('layouts.auth')

@section('title', 'Login | MarketFlow')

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
            <h2>Welcome Back!</h2>
            <p>Login to your MarketFlow account</p>
        </div>

        <div class="container" style="max-width: 420px;">

            <!-- SUCCESS MODAL -->
            <div class="modal fade" id="successModal" tabindex="-1"
                 aria-hidden="true">

                <div class="modal-dialog modal-dialog-centered">

                    <div class="modal-content text-center p-4">

                        <div class="text-success mb-3">
                            <i class="bi bi-check-circle-fill"
                               style="font-size: 60px;"></i>
                        </div>

                        <h4 class="fw-bold">Login Successful!</h4>

                        <p class="text-muted mb-0">
                            Welcome back to MarketFlow!
                        </p>

                        <p class="text-muted mt-2">
                            Redirecting to your dashboard...
                        </p>

                    </div>

                </div>

            </div>

            <!-- LOGIN FORM -->
            <form id="loginForm"
                  action="{{ route('login.store') }}"
                  method="POST"
                  novalidate>

                @csrf

                <!-- EMAIL -->
                <div class="form-group">

                    <label for="email">Email Address</label>

                    <input type="email"
                           id="email"
                           name="email"
                           placeholder="Enter your email address">

                    <span class="error-text email_error"></span>

                </div>

                <!-- PASSWORD -->
                <div class="form-group">

                    <label for="password">Password</label>

                    <input type="password"
                           id="password"
                           name="password"
                           placeholder="Enter your password">

                    <span class="error-text password_error"></span>

                </div>

                <!-- REMEMBER ME + FORGOT PASSWORD -->
                <div class="login-options">

    <div class="remember-me">
        <input type="checkbox" id="remember" name="remember" value="1">
        <label for="remember">Remember Me</label>
    </div>

    <a href="{{ route('password.request') }}" class="forgot-password">
    Forgot Password?
</a>

</div>

                <!-- LOGIN BUTTON -->
                <button type="submit"
                        id="submitBtn"
                        class="login-btn">

                    Login Account

                </button>

            </form>

        </div>

        <!-- REGISTER LINK -->
       
<!-- REGISTER LINKS -->
<div class="login-login">

    <p>Don't have a customer account?</p>

    <a href="{{ route('auth.customer-register') }}">
        Register as Customer
    </a>

    <p class="mt-3">Want to sell products on MarketFlow?</p>

    <a href="{{ route('auth.vendor-register') }}">
        Register as Vendor
    </a>

</div>


        <!-- BACK TO HOME -->
        <div class="login-back">

            <a href="{{ route('customer.home') }}">
                <i>←</i> Back to Home
            </a>

        </div>

    </div>

</div>

@endsection

@section('scripts')

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function () {

    $('#loginForm').submit(function (e) {

        e.preventDefault();

        let formData = $(this).serialize();

        $('.error-text').text('');

        $.ajax({

            url: '/login',

            type: 'POST',

            data: formData,

            headers: {
                'Accept': 'application/json'
            },

            success: function (response) {

                let modal = new bootstrap.Modal(
                    document.getElementById('successModal')
                );

                modal.show();

                setTimeout(function () {

                    window.location.href = response.redirect;

                }, 1500);

            },

            error: function (xhr) {

                if (xhr.status == 422) {

                    let errors = xhr.responseJSON.errors;

                    $.each(errors, function (field, messages) {

                        $('.' + field + '_error').text(messages[0]);

                    });

                } else {
                      alert('Something went wrong!');

                    console.log(xhr.responseText);

                }

            }

        });

    });

});
</script>

@endsection
