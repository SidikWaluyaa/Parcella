<?php

namespace Database\Factories;

use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Item>
 */
class ItemFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Item::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => 'BRG-' . $this->faker->unique()->numerify('#####'),
            'name' => 'Barang ' . $this->faker->unique()->words(2, true),
            'description' => $this->faker->sentence(),
            'unit' => $this->faker->randomElement(['pcs', 'kg', 'meter', 'liter', 'dus', 'pak']),
            'minimum_stock' => $this->faker->numberBetween(5, 50),
            'purchase_price' => $this->faker->numberBetween(1000, 500000),
        ];
    }
    /**
     * Configure the model factory.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Item $item) {
            $item->stockBalance()->create([
                'quantity' => $this->faker->numberBetween(0, 500),
            ]);
        });
    }
}
