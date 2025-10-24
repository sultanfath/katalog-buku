<?php
// app/Http/Controllers/Auth/RegisteredUserController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException; 
use Illuminate\Support\Facades\Log; // Digunakan untuk logging error konfigurasi (opsional)

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): \Illuminate\View\View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'registration_key' => ['required', 'string', 'max:255'], // VALIDASI FIELD BARU
        ]);
        
        // ***********************************************
        // LOGIKA UTAMA: Cek Kode Otentikasi
        // ***********************************************
        $secretKey = env('ADMIN_REGISTRATION_KEY'); 

        // 1. Cek jika kode rahasia belum di-set di .env (kesalahan konfigurasi)
        if (empty($secretKey)) {
             Log::error("ERROR FATAL: ADMIN_REGISTRATION_KEY tidak ditemukan di file .env! Harap perbaiki konfigurasi.");
        }
        
        // 2. Cek apakah kode yang dimasukkan pengguna SAMA dengan kode rahasia
        if ($request->registration_key !== $secretKey) {
            throw ValidationException::withMessages([
                'registration_key' => 'Kode Otentikasi tidak valid. Silakan hubungi admin Hanifida.',
            ]);
        }
        // ***********************************************

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'registration_key' => $request->registration_key, 
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }
}