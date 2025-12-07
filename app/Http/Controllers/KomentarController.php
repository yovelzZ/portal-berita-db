<?php

namespace App\Http\Controllers;

use App\Models\Komentar;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KomentarController extends Controller
{
    /**
     * Menyimpan komentar baru pada berita tertentu.
     * Endpoint dilindungi (protected).
     */
    public function store(Request $request, $beritaId)
    {
        // 1. Validasi input
        $request->validate([
            'isi' => 'required|string|max:1000',
        ]);

        // 2. Pastikan BeritaID valid
        $berita = Berita::findOrFail($beritaId);

        // 3. Buat komentar
        $komentar = Komentar::create([
            // Menggunakan $request->user()->id yang dijamin ada karena middleware 'auth:api'
            'user_id' => $request->user()->id, 
            'berita_id' => $berita->id,
            'isi' => $request->isi,
        ]);
        
        // Muat ulang relasi user pada komentar sebelum dikembalikan ke Flutter
        return response()->json([
            'message' => 'Komentar berhasil ditambahkan', 
            'komentar' => $komentar->load('user')
        ], 201);
    }
}