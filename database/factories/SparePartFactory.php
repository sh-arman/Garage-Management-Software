<?php

namespace Database\Factories;

use App\Models\SparePart;
use App\Models\SparePartVendor;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

class SparePartFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
        'vendor_id' =>Vendor::factory() ,
        'code_no' => $this->faker->unique()->numberBetween(100,900),
        'name' =>  $this->faker->firstName(),
        // 'price' => $this->faker->numberBetween(1,100),
        ];
    }
}
