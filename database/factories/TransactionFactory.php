<?php

namespace Database\Factories;

use App\Enums\TransactionTypeEnum;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Transaction::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = $this->faker->randomElement(TransactionTypeEnum::cases());
        
        return [
            'transaction_number' => 'TRX-' . $this->faker->unique()->numerify('#####'),
            'transaction_date' => $this->faker->dateTimeBetween('-3 months', 'now'),
            'type' => $type,
            'category' => $type === TransactionTypeEnum::INCOME ? 'Penjualan' : $this->faker->randomElement(['Bahan Baku', 'Operasional', 'Gaji']),
            'amount' => $this->faker->numberBetween(100000, 10000000),
            'description' => $this->faker->sentence(),
            'created_by' => User::inRandomOrder()->first()->id ?? User::factory(),
        ];
    }
}
