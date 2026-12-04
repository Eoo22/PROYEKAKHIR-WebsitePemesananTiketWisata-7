<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\PengelolaDestinationController;
use App\Http\Controllers\AdminPengelolaController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/destinasi', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinasi/{slug}', [DestinationController::class, 'show'])->name('destinations.show');
Route::get('/bantuan', [HelpController::class, 'index'])->name('help.index');
Route::post('/bantuan/kontak', [HelpController::class, 'contact'])->name('help.contact');

// Dashboard redirect by role
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user && $user->hasRole('Admin')) {
        return redirect()->route('admin.dashboard');
    } elseif ($user && $user->hasRole('Pengelola Wisata')) {
        return redirect()->route('pengelola.dashboard');
    }
    return redirect()->route('home');
})->middleware(['auth', 'active.account'])->name('dashboard');

// Authenticated Routes
Route::middleware(['auth', 'active.account'])->group(function () {
    // Customer Booking & Review Flows (KHUSUS role Pelanggan; Admin & Pengelola Wisata diblokir)
    Route::middleware(['role:Pelanggan'])->group(function () {
        Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
        Route::get('/bookings/{bookingCode}/payment', [BookingController::class, 'payment'])->name('bookings.payment');
        Route::post('/bookings/{bookingCode}/submit-proof', [BookingController::class, 'submitPaymentProof'])->name('bookings.submit-proof');
        Route::get('/bookings/{bookingCode}/eticket', [BookingController::class, 'eticket'])->name('bookings.eticket');
        Route::get('/tiket-saya', [BookingController::class, 'myBookings'])->name('customer.bookings');
        Route::post('/destinasi/{destination}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    });

    // Akses gambar bukti pembayaran (Pemesan, Admin, atau Pengelola destinasi terkait)
    Route::get('/bookings/{bookingCode}/proof-image', [BookingController::class, 'proofImage'])->name('bookings.proof-image');

    // Manajemen Destinasi & Verifikasi Pembayaran (Admin punya akses penuh setara Pengelola)
    Route::middleware(['role:Pengelola Wisata|Admin'])->group(function () {
        Route::get('/dashboard/pengelola/destinasi/tambah', [PengelolaDestinationController::class, 'create'])->name('pengelola.destinations.create');
        Route::post('/dashboard/pengelola/destinasi', [PengelolaDestinationController::class, 'store'])->name('pengelola.destinations.store');
        Route::get('/dashboard/pengelola/destinasi/{destination}/edit', [PengelolaDestinationController::class, 'edit'])->name('pengelola.destinations.edit');
        Route::put('/dashboard/pengelola/destinasi/{destination}', [PengelolaDestinationController::class, 'update'])->name('pengelola.destinations.update');
        Route::delete('/dashboard/pengelola/destinasi/{destination}', [PengelolaDestinationController::class, 'destroy'])->name('pengelola.destinations.destroy');
        Route::patch('/dashboard/pengelola/destinasi/{destination}/toggle-status', [PengelolaDestinationController::class, 'toggleStatus'])->name('pengelola.destinations.toggle-status');

        Route::post('/dashboard/bookings/{bookingCode}/verify', [BookingController::class, 'verifyPayment'])->name('dashboard.bookings.verify');
        Route::post('/dashboard/bookings/{bookingCode}/reject', [BookingController::class, 'rejectPayment'])->name('dashboard.bookings.reject');
    });

    // Panel Pengelola Wisata (Admin juga memiliki akses setara)
    Route::middleware(['role:Pengelola Wisata|Admin'])->group(function () {
        Route::get('/dashboard/pengelola', [DashboardController::class, 'pengelola'])->name('pengelola.dashboard');
    });

    // Panel & Fitur Khusus Super Admin
    Route::middleware(['role:Admin'])->group(function () {
        Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->name('admin.dashboard');
        Route::get('/dashboard/admin/bookings/{bookingCode}', [DashboardController::class, 'adminBookingDetail'])->name('admin.bookings.show');

        Route::post('/dashboard/admin/pengelola', [AdminPengelolaController::class, 'store'])->name('admin.pengelola.store');
        Route::post('/dashboard/admin/pengelola/replace', [AdminPengelolaController::class, 'replace'])->name('admin.pengelola.replace');
        Route::patch('/dashboard/admin/pengelola/{user}/activate', [AdminPengelolaController::class, 'activateExisting'])->name('admin.pengelola.activate');
        Route::patch('/dashboard/admin/pengelola/{user}/deactivate', [AdminPengelolaController::class, 'deactivate'])->name('admin.pengelola.deactivate');
    });

    // Breeze Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
