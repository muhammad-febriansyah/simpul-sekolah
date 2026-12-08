<?php

namespace Database\Factories;

use App\Models\Foundation;
use App\Models\SchoolUnit;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'foundation_id' => Foundation::factory(),
            'current_unit_id' => SchoolUnit::factory(),
            'user_id' => null,
            'nis_yayasan' => fake()->unique()->numerify('2026######'),
            'nisn' => fake()->numerify('00########'),
            'full_name' => fake()->name(),
            'nickname' => fake()->firstName(),
            'gender' => fake()->randomElement(['L', 'P']),
            'birth_place' => fake()->city(),
            'birth_date' => fake()->dateTimeBetween('-17 years', '-3 years')->format('Y-m-d'),
            'photo' => null,
            'photo_publish_consent' => true,
            'status' => 'active',
        ];
    }
}
