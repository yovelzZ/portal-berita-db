<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    /**
     * Mengambil daftar semua berita (bersama dengan penulis dan jumlah komentar).
     * Endpoint publik.
     */
    public function index()
    {
        // Menggunakan with(['user', 'komentars']) untuk Eager Loading.
        // Ini mencegah masalah N+1 dan meningkatkan performa.
        $beritas = Berita::with(['user', 'komentars'])->latest()->get();
        
        return response()->json($beritas);
    }

    /**
     * Mengambil detail satu berita spesifik.
     * Endpoint publik.
     */
    public function show($id)
    {
        // Eager Loading relasi yang lebih dalam:
        // berita -> user (penulis)
        // berita -> komentars -> user (siapa yang komentar)
        $berita = Berita::with(['user', 'komentars.user'])->findOrFail($id);
        
        return response()->json($berita);
    }

    // Catatan: Fungsi create, update, delete tidak dibuat karena fokus API ini adalah Konsumsi Berita dan Komentar.
}