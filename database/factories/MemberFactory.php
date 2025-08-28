<?php

namespace Database\Factories;

use App\Models\LibraryClass;
use App\Models\Major;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Member>
 */
class MemberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['siswa', 'guru', 'staff'];
        $type = fake()->randomElement($types);
        
        return [
            'member_id' => 'M' . fake()->unique()->numerify('######'),
            'barcode' => fake()->unique()->ean13(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'type' => $type,
            'class_id' => $type === 'siswa' ? LibraryClass::factory() : null,
            'major_id' => $type === 'siswa' ? Major::factory() : null,
            'address' => fake()->address(),
            'status' => fake()->randomElement(['active', 'inactive']),
            'joined_date' => fake()->dateTimeBetween('-2 years', 'now'),
        ];
    }
}