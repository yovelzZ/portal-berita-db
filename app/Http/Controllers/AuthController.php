<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Mendaftarkan pengguna baru dan mengembalikan token.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed', // 'confirmed' berarti harus ada 'password_confirmation'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Membuat Personal Access Token untuk otentikasi
        $token = $user->createToken('LaravelPassportApp')->accessToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ], 201); // 201 Created
    }

    /**
     * Melakukan login pengguna dan mengembalikan token.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            // Membuat Personal Access Token setelah berhasil login
            $token = $user->createToken('LaravelPassportApp')->accessToken;
            
            return response()->json([
                'user' => $user,
                'token' => $token
            ]);
        }

        // Jika kredensial salah, kembalikan error
        throw ValidationException::withMessages([
            'email' => ['Kredensial yang diberikan tidak cocok dengan catatan kami.'],
        ]);
    }

    /**
     * Mendapatkan detail pengguna yang sedang login (Memerlukan token).
     */
    public function user(Request $request)
    {
        return response()->json($request->user());
    }

    /**
     * Logout pengguna dengan membatalkan (revoke) token yang sedang digunakan.
     */
    public function logout(Request $request)
    {
        // Mendapatkan token saat ini dan membatalkannya
        $request->user()->token()->revoke();
        return response()->json(['message' => 'Successfully logged out']);
    }
}