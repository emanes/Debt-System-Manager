<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Debt>
 */
class DebtFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        return [
            'partner_id' => rand(1,4),
            'description' => fake('it_IT')->words(3, true),
            'external_id' => fake()->uuid(),
            'amount' => fake('it_IT')->randomFloat(2, 1, 15000),
            'due_date' => fake()->dateTimeBetween('-3 months', '+1 months'),
            'is_paid' => fake()->boolean(),
        ];
    }
}
