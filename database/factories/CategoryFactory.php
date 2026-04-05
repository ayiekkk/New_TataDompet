<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = $this->faker->randomElement(['income', 'expense']);
        return [
            'user_id' => 1, // pastikan user ada
            'type' => $type,
            'name' => $type === 'income'
                ? $this->faker->randomElement(['Gaji', 'Freelance', 'Bonus'])
                : $this->faker->randomElement(['Makan', 'Transport', 'Belanja', 'Hiburan']),
        ];
    }
}
