<?php

namespace Database\Factories;

use App\Models\ComplainCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class ComplainSubCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'complain_category_id' => ComplainCategory::factory(),
            'name' => $this->faker->name(),
        ];

    }
}
