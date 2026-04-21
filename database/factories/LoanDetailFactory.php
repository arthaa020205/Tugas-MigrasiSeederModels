<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Loan;
use App\Models\Book;

class LoanDetailFactory extends Factory
{
    public function definition(): array
    {
        return [
            'loan_id' => Loan::inRandomOrder()->value('id'),
            'book_id' => Book::inRandomOrder()->value('id'),
            'is_return' => fake()->boolean(),
        ];
    }
}