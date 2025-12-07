<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User; // Pastikan model User diimpor
use Illuminate\Support\Str;

class BeritaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $judul = $this->faker->sentence(8);

        return [
            // Pastikan user_id terisi dengan user yang ada
            'user_id' => User::factory(), 
            'judul' => $judul,
            'konten' => $this->faker->paragraphs(5, true), // 5 paragraf konten
            'slug' => Str::slug($judul) . '-' . time(),
        ];
    }
}