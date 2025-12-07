<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\KomentarController;

// --- Route Otentikasi (Publik) ---
// Tidak memerlukan token
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// --- Route Berita (Publik) ---
// Siapapun bisa mengakses data berita
Route::get('beritas', [BeritaController::class, 'index']);
Route::get('beritas/{id}', [BeritaController::class, 'show']);

// --- Route Protected (Memerlukan Token Passport) ---
// Middleware 'auth:api' akan memvalidasi token di header Authorization
Route::middleware('auth:api')->group(function () {
    // Otentikasi
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('user', [AuthController::class, 'user']);
    
    // Komentar (hanya user yang login yang bisa menambah komentar)
    Route::post('beritas/{beritaId}/komentars', [KomentarController::class, 'store']);
});