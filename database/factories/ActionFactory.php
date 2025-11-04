<?php

namespace Database\Factories;

use App\Models\Action;
use App\Models\Debt;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Action>
 */
class ActionFactory extends Factory
{
    protected $model = Action::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $debt = Debt::inRandomOrder()->first();

        if (!$debt) {
            $debt = Debt::factory()->create();
        }

        $actionDesc = [
            'Prima lettera di sollecito',
            'Contatto telefonico',
            'Invio email di diffida',
            'Accordo di rientro stabilito',
            'Richiesta informazioni aggiuntive'
        ];

        $actionDate = fake()->dateTimeBetween('-2 months', 'now')->format('Y-m-d');

        return [
            'debt_id' => $debt->id,
            'customer_id' => $debt->customer_id,
            'type' => fake()->randomElement(config('globals.ACTION_TYPES')),
            'description' => fake()->randomElement($actionDesc),
            'action_date' => $actionDate,
        ];
    }
}
