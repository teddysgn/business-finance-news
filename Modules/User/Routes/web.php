<?php

use Illuminate\Support\Facades\App;
use Modules\User\Controllers\UserController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Modules\User\Models\User_Setting;
use Illuminate\Support\Str;
use Modules\User\Controllers\AuthController;
use Modules\User\Middleware\CheckRole;
use Modules\Admin\Controllers\AdminController;

$namespace = 'Modules\\User\\Controllers';

// Guest routes (no auth required)
Route::middleware('web')->group(function () {
    //     // Auth routes
    //     Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    //     Route::post('/login', [AuthController::class, 'login']);
    //     Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    //     Route::post('/register', [AuthController::class, 'register']);

    //     // Password reset routes
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

    //     // Utility routes
    //     Route::get('/render-captcha', [UserController::class, 'renderCaptcha'])->name('captcha.render');
    //     Route::get('/check-captcha', [UserController::class, 'checkCaptcha'])->name('captcha.check');
    //     Route::get('/check-email', [UserController::class, 'checkEmailRegister'])->name('email.check');
    //     Route::get('/get-district', [UserController::class, 'getDistrict'])->name('get-district');
    //     Route::get('/get-ward', [UserController::class, 'getWard'])->name('get-ward');
});
Route::middleware('guest')->group(function () {
    Route::get('/dang-nhap', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/dang-nhap', [AuthController::class, 'login']);
    Route::get('/dang-ky', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/dang-ky', [AuthController::class, 'register']);
    Route::post('/clear-auth-tab', [AuthController::class, 'clearAuthTab'])->name('clear.auth.tab');

    // Google OAuth routes
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.login');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');
});
// Authenticated user routes
Route::middleware(['web', 'auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profile routes
    Route::prefix('thong-tin-ca-nhan')->group(function () {
        Route::get('/', [UserController::class, 'showProfile'])->name('user.profile');
        Route::put('/', [UserController::class, 'updateProfile'])->name('user.profile.update');
        Route::put('/password', [UserController::class, 'updatePassword'])->name('user.password.update');
    });

    // AJAX Profile routes
    Route::prefix('user')->group(function () {
        Route::post('/update-profile', [UserController::class, 'updateProfileAjax'])->name('user.update-profile');
        Route::post('/update-password', [UserController::class, 'updatePasswordAjax'])->name('user.update-password');
        Route::post('/update-avatar', [UserController::class, 'updateAvatar'])->name('user.update-avatar');
        Route::post('/remove-avatar', [UserController::class, 'removeAvatar'])->name('user.remove-avatar');
        Route::get('/reading-history', [UserController::class, 'getReadingHistory'])->name('user.reading-history');
    });

    // User dashboard
    // Route::get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
});

// Friendly link handling
Route::group(['module' => 'User', 'namespace' => $namespace, 'middleware' => 'web'], function () {
    $friendly_link = DB::table('friendly_link')
        ->where('friendly_link', Str::afterLast(Request()->path(), '/'))
        ->first();
    App::setLocale($friendly_link->lang ?? 'vi');
});

// Admin routes
Route::group(['prefix' => 'admin'], function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    // ... other admin routes ...
});
