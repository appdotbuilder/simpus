<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Borrowing>
 */
class BorrowingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $borrowedAt = fake()->dateTimeBetween('-2 months', 'now');
        $dueDate = (clone $borrowedAt)->modify('+7 days');
        $isReturned = fake()->boolean(70); // 70% chance of being returned
        $returnedAt = $isReturned ? fake()->dateTimeBetween($borrowedAt, 'now') : null;
        $isOverdue = !$isReturned && $dueDate < now();
        
        return [
            'transaction_code' => 'TRX' . fake()->unique()->numerify('########'),
            'member_id' => Member::factory(),
            'book_id' => Book::factory(),
            'borrowed_at' => $borrowedAt,
            'due_date' => $dueDate,
            'returned_at' => $returnedAt,
            'fine_amount' => $isOverdue ? fake()->numberBetween(1000, 10000) : 0,
            'status' => $returnedAt ? 'returned' : ($isOverdue ? 'overdue' : 'borrowed'),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}