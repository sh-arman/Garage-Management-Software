<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ReferrerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->firstName(),
            'email' => $this->faker->email(),
            'phone' => $this->faker->phoneNumber(),
            'nid' => $this->faker->isbn10,
            'bank_name' => $this->faker->lastName(),
            'bank_branch' => $this->faker->firstName(),
            'ac_no' => $this->faker->isbn10,

        ];
    }
}
