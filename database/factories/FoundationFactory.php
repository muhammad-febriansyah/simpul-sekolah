<?php

namespace Database\Factories;

use App\Models\Foundation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Foundation>
 */
class FoundationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Yayasan '.fake()->company(),
            'code' => strtoupper(fake()->unique()->bothify('YYS-###')),
            'logo' => null,
            'address' => fake()->address(),
            'phone' => '021'.fake()->numerify('#######'),
        ];
    }
}
