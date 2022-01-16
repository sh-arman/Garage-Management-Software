<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class VendorFactory extends Factory
{
    public function definition()
    {
        return [
            'vendor_type' => 'topgear',
            'company_name' => $this->faker->firstName(),
            'company_phone' => $this->faker->phoneNumber(),
            'company_email' => $this->faker->email(),
            'company_website' => $this->faker->url(),
            'company_address' => $this->faker->address(),
            'company_postal_code' => $this->faker->randomDigit(4),
            'supplier_name' =>$this->faker->firstName(),
            'supplier_phone'=>$this->faker->phoneNumber(),
            'supplier_email' =>$this->faker->email(),

        ];
    }
}
