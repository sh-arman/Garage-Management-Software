<?php

namespace Database\Factories;

use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceChargeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'service_category_id' => ServiceCategory::factory(),
            'description' => $this->faker->name(),
            'amount' => $this->faker->numberBetween(1,1000),
            'code' => $this->faker->unique()->firstName()
        ];
    }
}
