<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens; // HARUS ADA

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable; // Gunakan HasApiTokens

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    
    // RELASI: User punya banyak Berita
    public function beritas()
    {
        return $this->hasMany(Berita::class);
    }

    // RELASI: User punya banyak Komentar
    public function komentars()
    {
        return $this->hasMany(Komentar::class);
    }
}