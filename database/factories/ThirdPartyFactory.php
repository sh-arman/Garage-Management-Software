<?php

namespace Database\Factories;

use App\Models\ThirdParty;
use App\Models\ThirdPartyVendor;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

class ThirdPartyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'vendor_id' => Vendor::factory(),
            'description' => $this->faker->firstName(),
            // 'amount' => $this->faker->randomNumber(),
        ];
    }
}
