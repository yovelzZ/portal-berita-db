<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('komentars', function (Blueprint $table) {
            $table->id();
            
            // Foreign Key 1: Ke tabel 'users' (Siapa yang Komentar)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Foreign Key 2: Ke tabel 'beritas' (Di Berita Mana Komentar Berada)
            $table->foreignId('berita_id')->constrained()->onDelete('cascade');
            
            // Kolom Data Komentar
            $table->text('isi');
            
            $table->timestamps();
        });
    }
    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('komentars');
    }
};