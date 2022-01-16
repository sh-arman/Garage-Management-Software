<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\VehicleBrand;
use App\Models\VehicleModel;
use Illuminate\Database\Eloquent\Factories\Factory;

class VehicleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'customer_id' => Customer::factory(),
            'brand_id' => VehicleModel::factory(),
            'model_id' => VehicleModel::factory(),
            'year' => $this->faker->year(),
            'seats' => $this->faker->randomDigit(2),
            'colour' => $this ->faker->colorName(),
            'body_style' => $this->faker->name(),
            'vehicle_type' => $this->faker->lastName(),
            'fuel_type' => $this->faker->lastname(),
            'cc' => $this->faker->lastname(),
            'country_origin' => $this->faker->lastname(),
            'metro' => $this->faker->lastname(),
            'serial' => $this->faker->lastname(),
            'number_plate' => $this->faker->unique()->randomNumber(),
            // 'registration_number' => $this->faker->unique()->randomNumber(),
            'chesis_number' => $this->faker->unique()->lastname(),
            'engine_number' => $this->faker->unique()->lastname(),
            // 'odo' => $this->faker->randomNumber(2),
        ];

    }
}
