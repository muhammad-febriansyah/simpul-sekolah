<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\SchoolUnit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Classroom>
 */
class ClassroomFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'school_unit_id' => SchoolUnit::factory(),
            'academic_year_id' => AcademicYear::factory(),
            'homeroom_teacher_id' => null,
            'grade_level' => (string) fake()->numberBetween(1, 12),
            'name' => 'Kelas '.fake()->bothify('#?'),
            'capacity' => 30,
        ];
    }
}
