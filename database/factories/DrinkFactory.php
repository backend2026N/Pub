<?php

namespace Database\Factories;

use App\Models\Drink;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Package;
use App\Models\Type;

/**
 * @extends Factory<Drink>
 */
class DrinkFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array {

        return [
            
            "name" => fake()->randomElement([ "Dab", "Kóla", "Tea"] ),
            "amount" => fake()->numberBetween( 10, 100 ),
            "price" => fake()->numberBetween( 300, 2500 ),
            "type_id" => Type::factory(),
            "package_id" => Package::factory(),
        ];
    }
}
