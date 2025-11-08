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
        $debtDesc = [
            "Debito segnalato dal referente",
            "Importato da registro debiti",
            "Importo insoluto dopo fatturazione",
            "Saldo non pervenuto alla data prevista",
            "Dovuto per servizio non pagato",
            "Importo residuo da precedente piano di rientro",
            "Credito pendente da verifiche contabili",
            "Esposizione registrata durante audit interno",
            "Fattura scaduta non saldata",
            "Posizione debitoria trasferita dal partner"
        ];

        return [
            'partner_id' => rand(1,4),
            'description' => fake()->randomElement($debtDesc),
            'external_id' => fake()->uuid(),
            'amount' => fake('it_IT')->randomFloat(2, 1, 15000),
            'due_date' => fake()->dateTimeBetween('-3 months', '+1 months'),
            'is_paid' => fake()->boolean(),
        ];
    }
}
