<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Guest>
 */
class GuestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'institution' => fake()->company(),
            'phone' => fake()->phoneNumber(),
            'purpose' => fake()->randomElement([
                'Membaca buku',
                'Penelitian',
                'Mengerjakan tugas',
                'Mencari referensi',
                'Diskusi kelompok',
                'Konsultasi'
            ]),
            'visit_time' => fake()->dateTimeBetween('-1 month', 'now'),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}