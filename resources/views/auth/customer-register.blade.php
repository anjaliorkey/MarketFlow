
@extends('layouts.auth')

@section('title', 'Customer Registration | MarketFlow')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/customer-register.css') }}">

<style>
    .error-text {
        color: #dc3545;
        font-size: 13px;
        display: block;
        margin-top: 4px;
    }

    .is-invalid {
        border-color: #dc3545 !important;
    }

    .alert-success {
        color: #155724;
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 15px;
    }

    .alert-danger {
        color: #721c24;
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 15px;
    }
</style>
@endsection

@section('content')

<div class="register-page">

    <div class="register-card">

        <!-- LOGO -->
        <div class="register-logo">
            <a href="{{ url('/') }}">
                <img src="{{ asset('assets/images/marketflow-logo.png') }}"
                     alt="MarketFlow Logo">
            </a>

            <p>Your Marketplace, Your Choice</p>
        </div>

        <!-- HEADING -->
        <div class="register-heading">
            <h2>Create Your Account</h2>
            <p>Join MarketFlow and start shopping today!</p>
        </div>

        <div class="container" style="max-width: 420px;">

            <div id="successAlert"></div>

            <!-- SUCCESS MODAL -->
<div class="modal fade" id="successModal" tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content text-center p-4">

            <div class="text-success mb-3">
                <i class="bi bi-check-circle-fill"
                   style="font-size: 60px;"></i>
            </div>

            <h4 class="fw-bold">Registration Successful!</h4>

            <p class="text-muted mb-0">
                Welcome to MarketFlow! Your account has been created successfully.
            </p>

            <p class="text-muted mt-2">
                Redirecting to login page...
            </p>

        </div>

    </div>

</div>

            <!-- REGISTRATION FORM -->
            <form id="registerForm"
                  action="{{ route('register.store') }}"
                  method="POST"
                  novalidate>

                @csrf

                <!-- FULL NAME -->
                <div class="form-group">
                    <label for="name">Full Name</label>

                    <input type="text"
                           id="name"
                           name="name"
                           placeholder="Enter your full name">

                    <span class="error-text name_error"></span>
                </div>

                <!-- EMAIL -->
                <div class="form-group">
                    <label for="email">Email Address</label>

                    <input type="email"
                           id="email" 

                            
                           name="email"
                           placeholder="Enter your email address">

                    <span class="error-text email_error"></span>
                </div>

                <!-- MOBILE -->
                <div class="form-group">
                    <label for="mobile">Mobile Number</label>

                    <input type="tel"
                           id="mobile"
                           name="mobile"
                           maxlength="10"
                           placeholder="Enter your mobile number">

                    <span class="error-text mobile_error"></span>
                </div>

                <!-- PASSWORD -->
                <div class="form-group">
                    <label for="password">Password</label>

                    <input type="password"
                           id="password"
                           name="password"
                           placeholder="Create a password">

                    <span class="error-text password_error"></span>
                </div>

                <!-- CONFIRM PASSWORD -->
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>

                    <input type="password"
                           id="confirm_password"
                           name="password_confirmation"
                           placeholder="Confirm your password">

                    <span class="error-text password_confirmation_error"></span>
                </div>

                <!-- TERMS -->
                <div class="register-terms">

                    <input type="checkbox"
                           id="terms"
                           name="terms"
                           value="1">

                    <label for="terms">
                        I agree to the
                        <a href="#">Terms & Conditions</a>
                        and
                        <a href="#">Privacy Policy</a>
                    </label>

                    <span class="error-text terms_error"></span>
                </div>

                <!-- REGISTER BUTTON -->
                <button type="submit"
                        id="submitBtn"
                        class="register-btn">
                    Create Account
                </button>

            </form>

        </div>

        <!-- LOGIN LINK -->
        <div class="register-login">
            Already have an account?
            <a href="{{ url('/login') }}">Login</a>
        </div>

        <!-- BACK TO HOME -->
        <div class="register-back">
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

    $('#registerForm').submit(function (e) {

        e.preventDefault();

        let formData = $(this).serialize();

        $.ajax({

            url: '/register',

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

                    $('.error-text').text('');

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
