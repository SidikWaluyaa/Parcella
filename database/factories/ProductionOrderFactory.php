<?php

namespace Database\Factories;

use App\Enums\ProductionStatusEnum;
use App\Models\Parcel;
use App\Models\ProductionOrder;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductionOrder>
 */
class ProductionOrderFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ProductionOrder::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = $this->faker->randomElement(ProductionStatusEnum::cases());
        $user = User::inRandomOrder()->first() ?? User::factory();

        return [
            'order_number' => 'PO-' . $this->faker->unique()->numerify('#####'),
            'parcel_id' => Parcel::inRandomOrder()->first()->id ?? Parcel::factory(),
            'quantity' => $this->faker->numberBetween(1, 100),
            'status' => $status,
            'requested_by' => $user->id,
            'approved_by' => $status !== ProductionStatusEnum::DRAFT ? User::inRandomOrder()->first()->id : null,
            'notes' => $this->faker->optional()->sentence(),
            'started_at' => $status === ProductionStatusEnum::IN_PROGRESS || $status === ProductionStatusEnum::COMPLETED ? $this->faker->dateTimeBetween('-1 month', 'now') : null,
            'completed_at' => $status === ProductionStatusEnum::COMPLETED ? $this->faker->dateTimeBetween('now', '+1 month') : null,
        ];
    }
}
