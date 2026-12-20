<?php

namespace Database\Factories\Person;

use App\Enums\PersonType;
use App\Models\Person\Person;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Person>
 */
class PersonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->name(),
            'type' => fake()->randomElement(PersonType::cases()),
        ];
    }
}
