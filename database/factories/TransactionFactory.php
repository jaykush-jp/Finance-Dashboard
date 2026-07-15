<?php

namespace Database\Factories;

use App\Models\BankAccount;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    public function definition(): array
    {
        $type = fake()->randomElement(['income', 'expense']);

        return [
            'user_id'         => User::factory(),
            'bank_account_id' => BankAccount::factory(),
            'category_id'     => null,
            'type'            => $type,
            'amount'          => fake()->randomFloat(2, 100, 25000),
            'description'     => fake()->sentence(3),
            'occurred_on'     => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'priority'        => 'normal',
            'source'          => 'manual',
        ];
    }

    public function income(): static
    {
        return $this->state(fn () => ['type' => 'income']);
    }

    public function expense(): static
    {
        return $this->state(fn () => ['type' => 'expense']);
    }
}
