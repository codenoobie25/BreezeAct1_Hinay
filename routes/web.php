<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::view('/roomview', 'Rooms_View')->name('Rooms_View');
});
Route::middleware(['auth'])->group(function () {
    Route::view('/bookingview', 'Booking_View')->name('Booking_View');
});
Route::middleware(['auth'])->group(function () {
    Route::view('/bookinglistview', 'Booking_List_View')->name('Booking_List_View');
});
Route::middleware(['auth'])->group(function () {
    Route::view('/customerview', 'Customer_View')->name('Customer_View');
});
Route::middleware(['auth'])->group(function () {
    Route::view('/paymentview', 'Payment_View')->name('Payment_View');
});

require __DIR__ . '/auth.php';
