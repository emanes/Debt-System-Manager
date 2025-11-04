<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $first_name = fake('it_IT')->firstName();
        $last_name = fake('it_IT')->lastName();

        return [
            'user_id' => 1,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => strtolower(preg_replace("/[^a-zA-Z0-9]+/", "", $first_name.$last_name))."@".fake('it_IT')->safeEmailDomain(),
            'phone' => fake('it_IT')->phoneNumber(),
            'address' => fake('it_IT')->address(),
        ];
    }
}
