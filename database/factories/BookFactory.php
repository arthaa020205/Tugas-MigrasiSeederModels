<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Book;
use App\Models\Category;
use App\Models\Bookshelf;

class BookFactory extends Factory
{
    protected $model = Book::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'author' => fake()->name(),
            'year' => fake()->year(),
            'publisher' => fake()->company(),
            'city' => fake()->city(),
            'cover' => null,

            // 🔥 RELASI (WAJIB ADA DATA)
            'category_id' => Category::inRandomOrder()->value('id'),
            'bookshelf_id' => Bookshelf::inRandomOrder()->value('id'),
        ];
    }
}