<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// 1. Halaman Utama / Splash Screen
Route::get('/', function () {
    return view('welcome');
});

// 2. Halaman Form Login & Register
Route::get('/login', function () {
    return view('login');
})->name('login');

// 3. Logika Proses Login (BISA MEMBACA AKUN BAWAAN + AKUN BARU YANG DIDAFARKAN)
Route::post('/login', function (Request $request) {
    $email = $request->input('email');
    $password = $request->input('password');

    // Ambil data akun hasil pendaftaran dari Session (jika ada)
    $registeredEmail = session('registered_email');
    $registeredPassword = session('registered_password');

    // A. Cek Akun Baru yang barusan didaftarkan lewat gmail
    if ($email === $registeredEmail && $password === $registeredPassword) {
        return redirect('/user/dashboard');
    }

    // B. Cek Akun Bawaan Manual 1 (Farel)
    if ($email === 'farel@gmail.com' && $password === 'password123') {
        return redirect('/user/dashboard');
    }

    // C. Cek Akun Bawaan Manual 2 (Admin)
    if ($email === 'admin@gmail.com' && $password === 'password123') {
        return redirect('/admin/dashboard');
    }

    // Jika semuanya salah, kembalikan teks eror merah
    return back()->withErrors([
        'email' => 'Email atau password salah!',
    ]);
});

// ROUTE BARU: Menangkap Data dari Form "DAFTAR AKUN" agar bisa login
Route::post('/register', function (Request $request) {
    $email = $request->input('email');
    $password = $request->input('password');

    // Simpan data pendaftaran di dalam Session biar bisa dibaca pas login
    session([
        'registered_email' => $email,
        'registered_password' => $password
    ]);

    // Kembalikan ke halaman login dan kasih tanda sukses
    return redirect('/login?tab=login')->with('success', 'Akun berhasil terdaftar! Silakan login.');
});

// 4. Proses Logout
Route::post('/logout', function (Request $request) {
    // Bersihkan session pendaftaran saat logout jika ingin mengosongkan kembali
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

Route::get('/user/persahabatan', function () {
    return view('persahabatan');
});
