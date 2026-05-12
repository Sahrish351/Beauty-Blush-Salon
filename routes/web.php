<?php

use Illuminate\Support\Facades\Route;

// ==========================================
// FRONTEND PUBLIC ROUTES
// ==========================================

// Home Page
Route::get('/', [\App\Http\Controllers\Frontend\HomeController::class, 'index'])
    ->name('home');

// Services Pages
Route::get('/services/at-salon', [\App\Http\Controllers\Frontend\ServicePageController::class, 'atSalon'])
    ->name('services.at_salon');

Route::get('/services/at-home', [\App\Http\Controllers\Frontend\ServicePageController::class, 'atHome'])
    ->name('services.at_home');

Route::get('/services/{slug}', [\App\Http\Controllers\Frontend\ServicePageController::class, 'show'])
    ->name('services.show');

// Gallery Page
Route::get('/gallery', [\App\Http\Controllers\Frontend\HomeController::class, 'gallery'])
    ->name('gallery');

// Stylists Page
Route::get('/stylists', [\App\Http\Controllers\Frontend\StylistPageController::class, 'index'])
    ->name('stylists.index');

Route::get('/stylists/{id}', [\App\Http\Controllers\Frontend\StylistPageController::class, 'show'])
    ->name('stylists.show');

// About Page
Route::get('/about', [\App\Http\Controllers\Frontend\HomeController::class, 'about'])
    ->name('about');

Route::get('/contact', [\App\Http\Controllers\Frontend\HomeController::class, 'contact'])
    ->name('contact');

Route::post('/contact', [\App\Http\Controllers\Frontend\ContactController::class, 'send'])
    ->name('contact.send');

// ==========================================
// AUTH ROUTES (Login / Register)
// ==========================================

// Register
Route::get('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'showForm'])
    ->name('register');

Route::post('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'register'])
    ->name('register.post');

// Login
Route::get('/login', [\App\Http\Controllers\Auth\LoginController::class, 'showForm'])
    ->name('login');

Route::post('/login', [\App\Http\Controllers\Auth\LoginController::class, 'login'])
    ->name('login.post');


// Forgot Password Routes
Route::get('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'showForm'])
    ->name('password.forgot');

Route::post('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendLink'])
    ->name('password.forgot.post');

Route::get('/reset-password/{token}', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'showResetForm'])
    ->name('password.reset');

Route::post('/reset-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'resetPassword'])
    ->name('password.reset.post');
    

// Logout
Route::post('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])
    ->name('logout');

// ==========================================
// BOOKING ROUTES (Client Login ضروری ہے)
// ==========================================

Route::middleware(['checkauth', 'client'])->group(function () {

    // Step 1 - Service Select
    Route::get('/booking/service', [\App\Http\Controllers\Client\BookingController::class, 'selectService'])
        ->name('booking.service');

    Route::post('/booking/service', [\App\Http\Controllers\Client\BookingController::class, 'postService'])
        ->name('booking.service.post');

    // Step 2 - Stylist Select
    Route::get('/booking/stylist', [\App\Http\Controllers\Client\BookingController::class, 'selectStylist'])
        ->name('booking.stylist');

    Route::post('/booking/stylist', [\App\Http\Controllers\Client\BookingController::class, 'postStylist'])
        ->name('booking.stylist.post');

    // Step 3 - Time Slot Select
    Route::get('/booking/timeslot', [\App\Http\Controllers\Client\BookingController::class, 'selectTimeSlot'])
        ->name('booking.timeslot');

    Route::post('/booking/timeslot', [\App\Http\Controllers\Client\BookingController::class, 'postTimeSlot'])
        ->name('booking.timeslot.post');

    // Step 4 - Confirmation
    Route::get('/booking/confirm', [\App\Http\Controllers\Client\BookingController::class, 'confirm'])
        ->name('booking.confirm');

    Route::post('/booking/confirm', [\App\Http\Controllers\Client\BookingController::class, 'postConfirm'])
        ->name('booking.confirm.post');

    // Step 5 - Payment
    Route::get('/booking/payment', [\App\Http\Controllers\Client\BookingController::class, 'payment'])
        ->name('booking.payment');

    Route::post('/booking/payment', [\App\Http\Controllers\Client\BookingController::class, 'processPayment'])
        ->name('booking.payment.post');

    // Success Page
    Route::get('/booking/success', [\App\Http\Controllers\Client\BookingController::class, 'success'])
        ->name('booking.success');

    // Get Available Slots (AJAX)
    Route::get('/booking/slots/{stylistId}/{date}', [\App\Http\Controllers\Client\BookingController::class, 'getSlots'])
        ->name('booking.slots');
});

// ==========================================
// CLIENT DASHBOARD ROUTES
// ==========================================

Route::middleware(['checkauth', 'client'])->prefix('client')->name('client.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\Client\ClientDashboardController::class, 'index'])
        ->name('dashboard');

    // Appointments
    Route::get('/appointments', [\App\Http\Controllers\Client\AppointmentController::class, 'index'])
        ->name('appointments');

    Route::get('/appointments/{id}', [\App\Http\Controllers\Client\AppointmentController::class, 'show'])
        ->name('appointments.show');

    Route::post('/appointments/{id}/cancel', [\App\Http\Controllers\Client\AppointmentController::class, 'cancel'])
        ->name('appointments.cancel');

    // Profile
    Route::get('/profile', [\App\Http\Controllers\Client\ProfileController::class, 'edit'])
        ->name('profile');

    Route::post('/profile', [\App\Http\Controllers\Client\ProfileController::class, 'update'])
        ->name('profile.update');
});

// ==========================================
// ADMIN DASHBOARD ROUTES
// ==========================================

Route::middleware(['checkauth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])
        ->name('dashboard');

    // Services CRUD
    Route::get('/services', [\App\Http\Controllers\Admin\ServiceController::class, 'index'])
        ->name('services');

    Route::get('/services/create', [\App\Http\Controllers\Admin\ServiceController::class, 'create'])
        ->name('services.create');

    Route::post('/services', [\App\Http\Controllers\Admin\ServiceController::class, 'store'])
        ->name('services.store');

    Route::get('/services/{id}/edit', [\App\Http\Controllers\Admin\ServiceController::class, 'edit'])
        ->name('services.edit');

    Route::put('/services/{id}', [\App\Http\Controllers\Admin\ServiceController::class, 'update'])
        ->name('services.update');

    Route::delete('/services/{id}', [\App\Http\Controllers\Admin\ServiceController::class, 'destroy'])
        ->name('services.destroy');

    // Service Categories CRUD
    Route::get('/categories', [\App\Http\Controllers\Admin\ServiceController::class, 'categories'])
        ->name('categories');

    Route::post('/categories', [\App\Http\Controllers\Admin\ServiceController::class, 'storeCategory'])
        ->name('categories.store');

    Route::put('/categories/{id}', [\App\Http\Controllers\Admin\ServiceController::class, 'updateCategory'])
        ->name('categories.update');

    Route::delete('/categories/{id}', [\App\Http\Controllers\Admin\ServiceController::class, 'destroyCategory'])
        ->name('categories.destroy');

    // Stylists CRUD
    Route::get('/stylists', [\App\Http\Controllers\Admin\StylistController::class, 'index'])
        ->name('stylists');

    Route::get('/stylists/create', [\App\Http\Controllers\Admin\StylistController::class, 'create'])
        ->name('stylists.create');

    Route::post('/stylists', [\App\Http\Controllers\Admin\StylistController::class, 'store'])
        ->name('stylists.store');

    Route::get('/stylists/{id}/edit', [\App\Http\Controllers\Admin\StylistController::class, 'edit'])
        ->name('stylists.edit');

    Route::put('/stylists/{id}', [\App\Http\Controllers\Admin\StylistController::class, 'update'])
        ->name('stylists.update');

    Route::delete('/stylists/{id}', [\App\Http\Controllers\Admin\StylistController::class, 'destroy'])
        ->name('stylists.destroy');

    // Time Slots
    Route::get('/timeslots', [\App\Http\Controllers\Admin\StylistController::class, 'timeSlots'])
        ->name('timeslots');

    Route::post('/timeslots', [\App\Http\Controllers\Admin\StylistController::class, 'storeTimeSlot'])
        ->name('timeslots.store');

    Route::delete('/timeslots/{id}', [\App\Http\Controllers\Admin\StylistController::class, 'destroyTimeSlot'])
        ->name('timeslots.destroy');

    // Appointments
    Route::get('/appointments', [\App\Http\Controllers\Admin\AppointmentController::class, 'index'])
        ->name('appointments');

    Route::get('/appointments/{id}', [\App\Http\Controllers\Admin\AppointmentController::class, 'show'])
        ->name('appointments.show');

    Route::post('/appointments/{id}/approve', [\App\Http\Controllers\Admin\AppointmentController::class, 'approve'])
        ->name('appointments.approve');

    Route::post('/appointments/{id}/complete', [\App\Http\Controllers\Admin\AppointmentController::class, 'complete'])
        ->name('appointments.complete');

    Route::post('/appointments/{id}/cancel', [\App\Http\Controllers\Admin\AppointmentController::class, 'cancel'])
        ->name('appointments.cancel');

    // Payments
    Route::get('/payments', [\App\Http\Controllers\Admin\PaymentController::class, 'index'])
        ->name('payments');

    Route::get('/payments/{id}', [\App\Http\Controllers\Admin\PaymentController::class, 'show'])
        ->name('payments.show');

    // Clients List
    Route::get('/clients', [\App\Http\Controllers\Admin\ClientController::class, 'index'])
        ->name('clients');

    Route::get('/clients/{id}', [\App\Http\Controllers\Admin\ClientController::class, 'show'])
        ->name('clients.show');

    // Profile
    Route::get('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'edit'])
        ->name('profile');

    Route::post('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])
        ->name('profile.update');
});