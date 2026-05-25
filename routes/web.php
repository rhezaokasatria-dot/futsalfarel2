<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// 1. Halaman Utama / Splash Screen
Route::get('/', function () {
    return view('welcome');
});

// 2. Halaman Form Login
Route::get('/login', function () {
    return view('login');
})->name('login');

// 3. Logika Proses Login (JALAN PINTAS TANPA ERROR DATABASE)
Route::post('/login', function (Request $request) {
    $email = $request->input('email');
    $password = $request->input('password');

    // Cek langsung menggunakan teks manual
    if ($email === 'farel@gmail.com' && $password === 'password123') {
        return redirect('/user/dashboard');
    }

    if ($email === 'admin@gmail.com' && $password === 'password123') {
        return redirect('/admin/dashboard');
    }

    // Jika ketikan salah, kembalikan teks eror merah
    return back()->withErrors([
        'email' => 'Email atau password salah!',
    ]);
});

// 4. Proses Logout
Route::post('/logout', function (Request $request) {
    return redirect('/login');
});

// 5. HALAMAN KHUSUS ADMIN (TIM JUNA)
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin_dashboard');
    });
});

// 6. HALAMAN KHUSUS USER (TEAM FAREL)
Route::prefix('user')->group(function () {
    Route::get('/dashboard', function () {
        return view('user_dashboard');
    });
});

// ========================================================
// 7. JALUR RUTE TAMBAHAN UNTUK SLIDE DETAIL (FIGMA 4 SAMPAI 7)
// ========================================================
Route::get('/user/aktivitas', function () {
    return view('aktivitas');
});

Route::get('/user/latihan', function () {
    return view('latihan');
});

Route::get('/user/ucl', function () {
    return view('ucl');
});

// INI RUTE BARU YANG SAYA TAMBAHKAN, REL!
Route::get('/user/persahabatan', function () {
    return view('persahabatan');
});
