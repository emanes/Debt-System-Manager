<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Customer;
use App\Models\Action;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        \App\Models\User::factory()->create([
            'first_name' => 'Emilio',
            'last_name' => 'Manes',
            'email' => 'emanes@test.com',
            'password' => bcrypt('Admin123!'),
        ]);

        $partners = [
            [
                'name' => 'TIM',
                'mail' => 'ufficiodebiti@tim.it',
                'phone' => '02 123456789',
                'ref_name' => 'Ozzy',
                'ref_surname' => 'Osbourne',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Fastweb',
                'mail' => 'ufficiodebiti@Fastweb.it',
                'phone' => '02 987654',
                'ref_name' => 'Dave',
                'ref_surname' => 'Lombardo',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Enel Energia',
                'mail' => 'ufficiodebiti@enelenergia.it',
                'phone' => '06 112244',
                'ref_name' => 'Angus',
                'ref_surname' => 'Young',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Hera',
                'mail' => 'ufficiodebiti@hera.it',
                'phone' => '051 9933555',
                'ref_name' => 'Dimebag',
                'ref_surname' => 'Darrell',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('partners')->insert($partners);

        \App\Models\Customer::factory(10)->create()->each(function ($customer) {
            $customer->debts()->saveMany(\App\Models\Debt::factory(rand(2, 4))->make());
        });

        Action::factory(50)->create();
    }
}
