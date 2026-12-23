<?php

namespace Database\Factories;

use  App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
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
        return [
            'book_name' => fake()->name(),
//            'image_url' => fake()->randomElement([
//                'arabifani10.jpg',
//                'farsi10.jpg',
//                'fizik10.jpg',
//                'hendese10.jpg',
//                'karzaban10.jpg',
//                'negaresh10.jpg',
//                'riazi10.jpg',
//                'shimi10.jpg',
//                'zist10.jpg'
//            ]),
        ];
    }
}
