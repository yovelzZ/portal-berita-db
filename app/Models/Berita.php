<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    use HasFactory;
    
    protected $fillable = ['user_id', 'judul', 'konten', 'slug'];
    
    // RELASI: Berita dimiliki oleh satu User (Penulis)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    // RELASI: Berita punya banyak Komentar
    public function komentars()
    {
        return $this->hasMany(Komentar::class);
    }
}