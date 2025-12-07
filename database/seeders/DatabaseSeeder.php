<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
// Hapus atau komentari import Berita dan Komentar untuk saat ini

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. BUAT USER ADMIN SAJA DULU UNTUK TEST
        User::factory()->create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
        ]);

        // KOMENTARI SEMUA BARIS DI BAWAH INI SEMENTARA:
        // User::factory(5)->create();
        // $beritas = Berita::factory(20)->create();
        // foreach ($beritas as $berita) {
        //     Komentar::factory(5)->create(['berita_id' => $berita->id]);
        // }
    }
}