
@extends('layouts.auth')

@section('title', 'Vendor Registration | MarketFlow')

@section('content')

<div class="vendor-register-section">

    <div class="vendor-register-card">

        <!-- LOGO -->
        <div class="vendor-register-logo">
            <a href="{{ url('/') }}">
                <img src="{{ asset('assets/images/marketflow-logo.png') }}"
                     alt="MarketFlow Logo">
            </a>

            <p>Your Marketplace, Your Choice</p>
        </div>

        <!-- HEADING -->
        <div class="vendor-register-heading">
            <h2>Become a MarketFlow Vendor</h2>
            <p>Register your business and start selling with us!</p>
        </div>

        <div class="container" style="max-width: 550px;">

            <!-- GENERAL RESPONSE MESSAGE -->
            <div id="vendorSuccessAlert" role="alert"></div>

            <!-- SUCCESS MODAL -->
            <div class="modal fade"
                 id="vendorSuccessModal"
                 tabindex="-1"
                 aria-hidden="true">

                <div class="modal-dialog modal-dialog-centered">

                    <div class="modal-content text-center p-4">

                        <div class="text-success mb-3">
                            <i class="bi bi-check-circle-fill"
                               style="font-size: 60px;"></i>
                        </div>

                        <h4 class="fw-bold">Registration Successful!</h4>

                        <p class="text-muted mb-0">
                            Your vendor registration has been submitted successfully.
                        </p>

                        <p class="text-muted mt-2">
                            Your account is pending Admin approval.
                        </p>

                        <p class="text-muted">
                            Redirecting...
                        </p>

                    </div>

                </div>

            </div>

            <!-- VENDOR REGISTRATION FORM -->
            <form id="vendorRegisterForm"
                  action="{{ route('vendor-register.store') }}"
                  method="POST"
                  novalidate>

                @csrf

                <!-- BUSINESS INFORMATION -->
                <h5 class="vendor-section-title">
                    <i class="bi bi-shop"></i>
                    Business Information
                </h5>

                <!-- BUSINESS NAME -->
                <div class="vendor-form-group">

                    <label for="business_name">Business Name</label>

                    <input type="text"
                           id="business_name"
                           name="business_name"
                           placeholder="Enter your business name">

                    <span class="error-text business_name_error"></span>

                </div>

                <!-- BUSINESS ADDRESS -->
                <div class="vendor-form-group">

                    <label for="business_address">Business Address</label>

                    <textarea id="business_address"
                              name="business_address"
                              rows="3"
                              placeholder="Enter your complete business address"></textarea>

                    <span class="error-text business_address_error"></span>

                </div>

                <!-- BUSINESS DESCRIPTION -->
                <div class="vendor-form-group">

                    <label for="business_description">
                        Business Description
                    </label>

                    <textarea id="business_description"
                              name="business_description"
                              rows="3"
                              placeholder="Describe your business"></textarea>

                    <span class="error-text business_description_error"></span>

                </div>

                <!-- OWNER INFORMATION -->
                <h5 class="vendor-section-title">
                    <i class="bi bi-person-circle"></i>
                    Owner Information
                </h5>

                <!-- OWNER NAME -->
                <div class="vendor-form-group">

                    <label for="owner_name">Owner Full Name</label>

                    <input type="text"
                           id="owner_name"
                           name="owner_name"
                           placeholder="Enter owner's full name">

                    <span class="error-text owner_name_error"></span>

                </div>

                <!-- EMAIL -->
                <div class="vendor-form-group">

                    <label for="owner_email">Email Address</label>

                    <input type="email"
                           id="owner_email"
                           name="owner_email"
                           placeholder="Enter your email address">

                    <span class="error-text owner_email_error"></span>

                </div>

                <!-- MOBILE -->
                <div class="vendor-form-group">

                    <label for="owner_mobile">Mobile Number</label>

                    <input type="tel"
                           id="owner_mobile"
                           name="owner_mobile"
                           maxlength="10"
                           placeholder="Enter your mobile number">

                    <span class="error-text owner_mobile_error"></span>

                </div>

                <!-- PASSWORD -->
                <div class="vendor-form-group">

                    <label for="owner_password">Password</label>

                    <input type="password"
                           id="owner_password"
                           name="owner_password"
                           placeholder="Create a password">

                    <span class="error-text owner_password_error"></span>

                </div>

                <!-- CONFIRM PASSWORD -->
                <div class="vendor-form-group">

                    <label for="owner_password_confirmation">
                        Confirm Password
                    </label>

                    <input type="password"
                           id="owner_password_confirmation"
                           name="owner_password_confirmation"
                           placeholder="Confirm your password">

                    <span class="error-text owner_password_confirmation_error"></span>

                </div>

                <!-- TERMS -->
                <div class="vendor-register-terms">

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

                </div>

                <span class="error-text terms_error"></span>

                <!-- REGISTER BUTTON -->
                <button type="submit"
                        id="vendorSubmitBtn"
                        class="vendor-register-btn">

                    Register as Vendor

                </button>

            </form>

        </div>

        <!-- LOGIN LINK -->
        <div class="vendor-register-login">

            Already have an account?

            <a href="{{ url('/login') }}">Login</a>

        </div>

        <!-- BACK TO HOME -->
        <div class="vendor-register-back">

            <a href="{{ url('/') }}">
                ← Back to Home
            </a>

        </div>

    </div>

</div>

@endsection


@section('scripts')

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function () {

    $('#vendorRegisterForm').submit(function (e) {

        e.preventDefault();

        console.log('Vendor AJAX handler is running');

        let formData = $(this).serialize();

        $.ajax({

            url: '/vendor-register',

            type: 'POST',

            data: formData,

            headers: {
                'Accept': 'application/json'
            },

            success: function (response) {

                let modal = new bootstrap.Modal(
                    document.getElementById('vendorSuccessModal')
                );

                modal.show();

                setTimeout(function () {
                    window.location.href = response.redirect;
                }, 1500);

            },

            error: function (xhr) {

                console.log('Status:', xhr.status);
                console.log('Response:', xhr.responseJSON);

                if (xhr.status === 422) {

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
