<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Berita;

class KomentarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Komentar harus terkait dengan user dan berita yang sudah ada
            'user_id' => User::factory(), 
            'berita_id' => Berita::factory(),
            'isi' => $this->faker->paragraph(2),
        ];
    }
}