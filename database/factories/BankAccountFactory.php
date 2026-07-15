<?php

namespace Database\Factories;

use App\Models\BankAccount;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BankAccountFactory extends Factory
{
    protected $model = BankAccount::class;

    public function definition(): array
    {
        $opening = fake()->randomFloat(2, 1000, 100000);

        return [
            'user_id'         => User::factory(),
            'bank_name'       => fake()->randomElement(['HDFC Bank', 'ICICI Bank', 'SBI', 'Axis Bank', 'Kotak']),
            'account_holder'  => fake()->name(),
            'account_number'  => fake()->numerify('##########'),
            'ifsc'            => strtoupper(fake()->bothify('????0######')),
            'opening_balance' => $opening,
            'current_balance' => $opening,
            'account_type'    => fake()->randomElement(['savings', 'current', 'salary']),
            'is_cash'         => false,
            'status'          => true,
            'color'           => fake()->hexColor(),
        ];
    }

    public function cash(): static
    {
        return $this->state(fn () => [
            'bank_name'    => 'Cash Wallet',
            'account_type' => 'cash',
            'is_cash'      => true,
        ]);
    }
}
