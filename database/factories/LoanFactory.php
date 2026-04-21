<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class LoanFactory extends Factory
{
    public function definition(): array
    {
        $loanDate = fake()->dateTimeBetween('-2 months', 'now');

        return [
            'user_npm' => User::inRandomOrder()->value('npm'),
            'loan_at' => $loanDate,
            'return_at' => (clone $loanDate)->modify('+'.rand(3,14).' days'),
        ];
    }
}