<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;

// Admin Controllers
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminBookingController;

// Landlord Controllers
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\Admin\AdminPropertyController;
use App\Http\Controllers\Admin\AdminDashboardController;

// Tenant Controllers
use App\Http\Controllers\Tenant\TenantBookingController;
use App\Http\Controllers\Tenant\TenantDashboardController;

use App\Http\Controllers\Landlord\LandlordBookingController;
use App\Http\Controllers\Landlord\LandlordPropertyController;
use App\Http\Controllers\Landlord\LandlordDashboardController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Property Routes (Public)
Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
Route::get('/properties/{slug}', [PropertyController::class, 'show'])->name('properties.show');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    // Profile Routes (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');

    

    // Dashboard Router (redirects based on role)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Booking Routes
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::patch('/bookings/{id}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');

    // Review Routes
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Properties Management
    Route::get('/properties', [AdminPropertyController::class, 'index'])->name('properties.index');
    Route::get('/properties/{id}', [AdminPropertyController::class, 'show'])->name('properties.show');
    Route::delete('/properties/{id}', [AdminPropertyController::class, 'destroy'])->name('properties.destroy');
    Route::patch('/properties/{id}/toggle-featured', [AdminPropertyController::class, 'toggleFeatured'])->name('properties.toggle-featured');
    Route::patch('/properties/{id}/update-status', [AdminPropertyController::class, 'updateStatus'])->name('properties.update-status');

    // Bookings Management
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{id}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{id}/update-status', [AdminBookingController::class, 'updateStatus'])->name('bookings.update-status');

    // Users Management
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{id}', [AdminUserController::class, 'show'])->name('users.show');
    Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    // Contact Messages
    Route::get('/contacts', [AdminContactController::class, 'index'])->name('contacts.index');
    Route::get('/contacts/{id}', [AdminContactController::class, 'show'])->name('contacts.show');
    Route::post('/contacts/{id}/reply', [AdminContactController::class, 'reply'])->name('contacts.reply');
    Route::delete('/contacts/{id}', [AdminContactController::class, 'destroy'])->name('contacts.destroy');
    Route::patch('/contacts/{id}/mark-read', [AdminContactController::class, 'markAsRead'])->name('contacts.mark-read');

});




/*
|--------------------------------------------------------------------------
| Landlord Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:landlord'])->prefix('landlord')->name('landlord.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [LandlordDashboardController::class, 'index'])->name('dashboard');

    // Properties Management
    Route::get('/properties', [LandlordPropertyController::class, 'index'])->name('properties.index');
    Route::get('/properties/create', [LandlordPropertyController::class, 'create'])->name('properties.create');
    Route::post('/properties', [LandlordPropertyController::class, 'store'])->name('properties.store');
    Route::get('/properties/{id}', [LandlordPropertyController::class, 'show'])->name('properties.show');
    Route::get('/properties/{id}/edit', [LandlordPropertyController::class, 'edit'])->name('properties.edit');
    Route::put('/properties/{id}', [LandlordPropertyController::class, 'update'])->name('properties.update');
    Route::delete('/properties/{id}', [LandlordPropertyController::class, 'destroy'])->name('properties.destroy');
    
    // Property Images Management
    Route::delete('/properties/{propertyId}/images/{imageId}', [LandlordPropertyController::class, 'deleteImage'])->name('properties.images.delete');
    Route::patch('/properties/{propertyId}/images/{imageId}/set-primary', [LandlordPropertyController::class, 'setPrimaryImage'])->name('properties.images.set-primary');

    // Bookings Management
    Route::get('/bookings', [LandlordBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{id}', [LandlordBookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{id}/approve', [LandlordBookingController::class, 'approve'])->name('bookings.approve');
    Route::patch('/bookings/{id}/reject', [LandlordBookingController::class, 'reject'])->name('bookings.reject');
    Route::patch('/bookings/{id}/activate', [LandlordBookingController::class, 'activate'])->name('bookings.activate');
    Route::patch('/bookings/{id}/complete', [LandlordBookingController::class, 'complete'])->name('bookings.complete');
});

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:tenant'])->prefix('tenant')->name('tenant.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [TenantDashboardController::class, 'index'])->name('dashboard');

    // Bookings Management
    Route::get('/bookings', [TenantBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{id}', [TenantBookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{id}/cancel', [TenantBookingController::class, 'cancel'])->name('bookings.cancel');
});



Route::get('/test-email', function() {
    try {
        Mail::raw('This is a test email from Property Rental System', function ($message) {
            $message->to(env('ADMIN_EMAIL', 'admin@example.com'))
                    ->subject('Test Email');
        });
        
        return 'Email sent successfully! Check your inbox.';
    } catch (\Exception $e) {
        return 'Email failed: ' . $e->getMessage();
    }
})->middleware('auth');

// Include auth routes (login, register, etc.)
require __DIR__.'/auth.php';




