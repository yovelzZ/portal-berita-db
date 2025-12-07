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
        Schema::create('beritas', function (Blueprint $table) {
            $table->id();
            
            // Foreign Key ke tabel 'users' (Penulis Berita)
            // 'constrained()' memastikan kolom 'user_id' terhubung ke kolom 'id' di tabel 'users'.
            // 'onDelete('cascade')' memastikan berita terhapus jika penulisnya dihapus.
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Kolom Data Berita
            $table->string('judul');
            $table->text('konten');
            $table->string('slug')->unique();
            
            $table->timestamps();
        });
    }
    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beritas');
    }
};