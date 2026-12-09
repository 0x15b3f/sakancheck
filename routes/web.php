<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InspectorController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

// ===== صفحات عامة =====
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/how', [HomeController::class, 'how'])->name('how');
Route::get('/properties', [PropertyController::class, 'index'])->name('properties');
Route::get('/properties/{property}', [PropertyController::class, 'show'])->name('properties.show');

// ===== الدخول والتسجيل =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendReset'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'reset'])->name('password.update');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ===== حساب الباحث عن سكن =====
Route::middleware(['auth', 'role:renter'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/properties/{property}/book', [BookingController::class, 'store'])->name('bookings.store');
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('/bookings/{booking}/review', [ReviewController::class, 'store'])->name('reviews.store');
    Route::post('/properties/{property}/favorite', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
});

// ===== حساب المالك =====
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/', [OwnerController::class, 'dashboard'])->name('dashboard');
    Route::get('/properties/create', [OwnerController::class, 'create'])->name('properties.create');
    Route::post('/properties', [OwnerController::class, 'store'])->name('properties.store');
    Route::get('/properties/{property}/edit', [OwnerController::class, 'edit'])->name('properties.edit');
    Route::post('/properties/{property}', [OwnerController::class, 'update'])->name('properties.update');
    Route::post('/bookings/{booking}/decision', [OwnerController::class, 'bookingDecision'])->name('bookings.decision');
    Route::post('/bookings/{booking}/contract', [OwnerController::class, 'storeContract'])->name('bookings.contract');
});

// ===== حساب المفتش =====
Route::middleware(['auth', 'role:inspector'])->prefix('inspector')->name('inspector.')->group(function () {
    Route::get('/', [InspectorController::class, 'dashboard'])->name('dashboard');
    Route::get('/inspections/{inspection}', [InspectorController::class, 'show'])->name('show');
    Route::post('/inspections/{inspection}/claim', [InspectorController::class, 'claim'])->name('claim');
    Route::post('/inspections/{inspection}/submit', [InspectorController::class, 'submit'])->name('submit');
});

// ===== حساب الإدارة =====
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/properties', [AdminController::class, 'properties'])->name('properties');
    Route::post('/properties/{property}/decision', [AdminController::class, 'decideProperty'])->name('properties.decision');
    Route::post('/properties/{property}/assign', [AdminController::class, 'assignInspector'])->name('properties.assign');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{user}/status', [AdminController::class, 'decideUser'])->name('users.status');
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
    Route::post('/bookings/{booking}/decision', [AdminController::class, 'decideBooking'])->name('bookings.decision');
    Route::get('/contracts', [AdminController::class, 'contracts'])->name('contracts');
    Route::get('/reviews', [AdminController::class, 'reviews'])->name('reviews');
    Route::get('/audit', [AdminController::class, 'audit'])->name('audit');
    Route::post('/reviews/{review}/decision', [AdminController::class, 'decideReview'])->name('reviews.decision');
    Route::post('/contracts/{contract}/payments', [ContractController::class, 'storePayment'])->name('payments.store');
    Route::post('/payments/{payment}/paid', [ContractController::class, 'markPaid'])->name('payments.paid');
});

// ===== مشترك =====
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/read', [NotificationController::class, 'readAll'])->name('notifications.read');
    Route::post('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
    Route::get('/contracts/{contract}', [ContractController::class, 'show'])->name('contracts.show');
    Route::post('/contracts/{contract}/sign', [ContractController::class, 'sign'])->name('contracts.sign');
});
