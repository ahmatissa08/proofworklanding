<?php

use App\Http\Controllers\WaitlistController;
use App\Http\Middleware\AdminAuth;
use Illuminate\Support\Facades\Route;

// ── Public routes
Route::get('/', [WaitlistController::class, 'index'])->name('home');
Route::post('/waitlist', [WaitlistController::class, 'store'])->name('waitlist.store')
     ->middleware('throttle:10,1'); // max 10 signups per minute per IP

// ── Admin routes
Route::middleware([AdminAuth::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [WaitlistController::class, 'admin'])->name('waitlist');
    Route::get('/export', [WaitlistController::class, 'export'])->name('export');
    Route::post('/logout', function () {
        session()->forget('proofwork_admin');
        return redirect('/');
    })->name('logout');
});

// Admin login POST (outside group so middleware doesn't block it before session check)
Route::post('/admin/login', function () {
    $password = config('proofwork.admin_password');
    if (request('password') === $password) {
        session(['proofwork_admin' => true]);
        return redirect()->route('admin.waitlist');
    }
    return back()->withErrors(['password' => 'Wrong password']);
})->name('admin.login');
