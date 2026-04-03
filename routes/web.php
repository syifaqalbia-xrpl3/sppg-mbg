<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login']);
Route::post('/admin/logout', [AuthController::class, 'logout']);

Route::get('/admin/dashboard', function () {
    return view('backend.dashboard');
})->middleware('auth');

Route::middleware(['auth'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('backend.dashboard');
    });

    // Admin SPPG
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/users', function () {
            return 'Kelola User';
        });
        Route::get('/admin/sekolah', function () {
            return 'Kelola Sekolah';
        });
        Route::get('/admin/tim-sppg', function () {
            return 'Kelola Tim SPPG';
        });
    });

    // Petugas Gizi
    Route::middleware(['role:gizi'])->group(function () {
        Route::get('/gizi/menu', function () {
            return 'Kelola Menu';
        });
        Route::get('/gizi/gizi', function () {
            return 'Input Gizi';
        });
    });

    // Petugas Pengaduan
    Route::middleware(['role:pengaduan'])->group(function () {
        Route::get('/aduan', function () {
            return 'Kelola Pengaduan';
        });
    });

});

Route::middleware(['auth'])->get('/admin/dashboard', function () {

    $role = Auth::user()->role;

    if ($role === 'admin') {
        return view('backend.dashboard-admin');
    }

    if ($role === 'gizi') {
        return view('backend.dashboard-gizi');
    }

    if ($role === 'pengaduan') {
        return view('backend.dashboard-pengaduan');
    }

    abort(403);
}); 
