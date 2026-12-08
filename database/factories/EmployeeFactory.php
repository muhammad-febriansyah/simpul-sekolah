<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\Foundation;
use App\Models\SchoolUnit;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'foundation_id' => Foundation::factory(),
            'school_unit_id' => SchoolUnit::factory(),
            'user_id' => User::factory(),
            'nip' => fake()->unique()->numerify('1990########'),
            'position' => fake()->randomElement(['Guru Kelas', 'Guru Mapel', 'Staff TU', 'Bendahara']),
            'employment_type' => fake()->randomElement(['tetap', 'kontrak', 'honorer']),
            'base_salary' => fake()->numberBetween(3500000, 8000000),
            'join_date' => fake()->dateTimeBetween('-5 years', '-1 month')->format('Y-m-d'),
        ];
    }
}
