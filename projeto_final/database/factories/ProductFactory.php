<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true), 
            'description' => fake()->sentence(),
            'size' => fake()->randomElement(['S', 'M', 'L', 'XL']), // escolhe um ao calhas
            'price' => fake()->randomFloat(2, 10, 100), // preco entre 10.00 e 100.00 
            'stock' => fake()->numberBetween(1, 50), // stock entre 1 e 50
            'image_path' => null, // sem imagem por agora
        ];
    }
}
