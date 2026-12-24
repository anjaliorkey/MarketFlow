
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\VendorController;
use App\Http\Controllers\Admin\VendorApprovalController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\vendor\VendorDashboardController;
use App\Http\Controllers\Admin\CustomerManagementController;
Route::get('/', function () {
    return view('welcome');
});

// Customer Registration Page
Route::get('/customer/register', [RegisterController::class, 'index'])->name('auth.customer-register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

// Common Login Page
Route::get('/login', [LoginController::class, 'index'])->name('auth.common-login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');


// vendor Registration Page
Route::get('/vendor/register', [VendorController::class, 'index'])->name('auth.vendor-register');
Route::post('/vendor-register', [VendorController::class, 'store'])->name('vendor-register.store');

// CUSTOMER ROUTES
// Public Customer Home Page
Route::get('/customer/home', [CustomerController::class, 'index'])
    ->name('customer.home');

// Route::middleware(['role:customer'])->group(function () {

//     Route::get('/customer/home', [CustomerController::class, 'index'])->name('customer.home');

// });


// FORGOT PASSWORD
Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotPasswordForm'])
    ->name('password.request');

Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
    ->name('password.email');

// RESET PASSWORD
Route::get('/reset-password/{token}', function (string $token) {
    return view('auth.reset-password', ['token' => $token]);
})->name('password.reset');

// UPDATE PASSWORD
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])
    ->name('password.update');


// ADMIN ROUTES
Route::middleware(['role:admin'])->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // VENDOR MANAGEMENT
    Route::get('/admin/vendors', [VendorApprovalController::class, 'allVendors'])->name('admin.vendors.index');
    Route::get('/admin/vendors/pending', [VendorApprovalController::class, 'index'])->name('admin.vendors.pending');
    Route::post('/admin/vendors/{id}/approve', [VendorApprovalController::class, 'approve'])->name('admin.vendors.approve');
    Route::post('/admin/vendors/{id}/reject', [VendorApprovalController::class, 'reject'])->name('admin.vendors.reject');
    Route::get('/admin/vendors/rejected', [VendorApprovalController::class, 'rejectedVendors'])->name('admin.vendors.rejected');
    Route::get('/admin/vendors/approved', [VendorApprovalController::class, 'approvedVendors'])->name('admin.vendors.approved');
    Route::get('/admin/customers', [CustomerManagementController::class, 'index'])->name('admin.customers.index');

});


// VENDOR ROUTES
Route::middleware(['role:vendor', 'vendor.approved'])->group(function () {

    Route::get('/vendor/dashboard', [VendorDashboardController::class, 'index'])
        ->name('vendor.dashboard');

});


Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');