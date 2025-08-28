<?php

namespace Database\Factories;

use App\Models\BookCategory;
use App\Models\BookSource;
use App\Models\BookType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $stock = fake()->numberBetween(1, 5);
        
        return [
            'isbn' => fake()->unique()->isbn13(),
            'barcode' => fake()->unique()->ean13(),
            'title' => fake()->sentence(3),
            'author' => fake()->name(),
            'publisher' => fake()->company(),
            'year' => fake()->numberBetween(2010, 2024),
            'pages' => fake()->numberBetween(100, 500),
            'category_id' => BookCategory::factory(),
            'type_id' => BookType::factory(),
            'source_id' => BookSource::factory(),
            'stock_total' => $stock,
            'stock_available' => fake()->numberBetween(0, $stock),
            'description' => fake()->paragraph(),
            'status' => fake()->randomElement(['available', 'unavailable']),
        ];
    }
}