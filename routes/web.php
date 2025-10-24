<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KatalogController; 
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BukuController; 

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Semua route Anda didefinisikan di sini.
|
*/

// ROUTE 1: HOME / ROOT (FIXED LOGOUT REDIRECT)
// Route ini menangani permintaan root '/' dan tujuan redirect default setelah logout.
Route::get('/', function () {
    // Jika user sudah login, arahkan ke dashboard.
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    
    // Jika user belum login (setelah logout), langsung tampilkan halaman Katalog.
    $controller = new KatalogController();
    return $controller->index();
    
})->name('home'); 
// Nama 'home' adalah target default dari proses logout.

// --- ROUTE PUBLIK ---

// ROUTE 2: KATALOG PUBLIK (Untuk link di navbar)
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');

// ROUTE 3: TENTANG KAMI
Route::get('/tentang-kami', function () {
    return view('tentang_kami');
})->name('tentang_kami');


// --- ROUTE YANG MEMBUTUHKAN LOGIN (MIDDLEWARE 'AUTH') ---
Route::middleware('auth')->group(function () {
    
    // ROUTE 4: DASHBOARD
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware(['auth', 'verified'])->name('dashboard');

    // ROUTE 5: PROFILE 
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update'); 
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
    
    // ROUTE 6: ADMIN BUKU 
    Route::resource('admin/buku', BukuController::class)->names('admin.buku'); 
});

// ROUTE 7: AUTH (LOGIN, REGISTER, LOGOUT)
require __DIR__.'/auth.php';