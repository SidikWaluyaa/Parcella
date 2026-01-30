<?php

namespace Database\Factories;

use App\Models\Parcel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Parcel>
 */
class ParcelFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Parcel::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $cost = $this->faker->numberBetween(50000, 500000);
        return [
            'code' => 'PKT-' . $this->faker->unique()->numerify('#####'),
            'name' => 'Paket ' . $this->faker->unique()->words(2, true),
            'description' => $this->faker->sentence(),
            'estimated_cost' => $cost,
            'selling_price' => $cost * 1.5, // 50% margin
            'is_active' => true,
        ];
    }
}
