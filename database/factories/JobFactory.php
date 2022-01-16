<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class JobFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {

        return [
            'job_card_no' => $this->faker->randomDigit(),
            'customer_id' => $this->faker->randomDigit(),
            'vehicle_id' => $this->faker->randomDigit(),
            'nature' => $this->faker->word(),
            'description' => $this->faker->sentence(),
        ];
    }
}
