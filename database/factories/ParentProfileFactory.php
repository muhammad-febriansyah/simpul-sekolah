<?php

namespace Database\Factories;

use App\Models\ParentProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ParentProfile>
 */
class ParentProfileFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nik' => fake()->numerify('3273############'),
            'occupation' => fake()->jobTitle(),
            'address' => fake()->address(),
            'emergency_phone' => '08'.fake()->numerify('##########'),
        ];
    }
}
