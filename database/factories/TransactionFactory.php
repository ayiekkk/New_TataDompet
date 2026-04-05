<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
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
            'category_id' => rand(1, 20), // sesuaikan dengan data category kamu
            'type' => $type,
            'amount' => $type === 'income'
                ? $this->faker->numberBetween(500000, 5000000)
                : $this->faker->numberBetween(10000, 200000),
            'note' => $this->faker->sentence(),
            'date' => $this->faker->dateTimeBetween('-2 months', 'now')->format('Y-m-d'),
        ];
    }
}
