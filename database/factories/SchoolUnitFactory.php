<?php

namespace Database\Factories;

use App\Enums\SchoolLevel;
use App\Models\Foundation;
use App\Models\SchoolUnit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SchoolUnit>
 */
class SchoolUnitFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $level = fake()->randomElement(SchoolLevel::cases());

        return [
            'foundation_id' => Foundation::factory(),
            'name' => $level->shortLabel().' '.fake()->company(),
            'level' => $level,
            'npsn' => fake()->numerify('########'),
            'address' => fake()->address(),
            'settings' => [
                'check_in_time' => '07:00',
                'late_tolerance_minutes' => 15,
                'check_out_time' => '14:00',
                'alpha_cutoff_time' => '09:00',
                'enable_daily_report' => in_array($level, [SchoolLevel::Playgroup, SchoolLevel::Tk], true),
                'enable_pickup_verification' => in_array($level, [SchoolLevel::Playgroup, SchoolLevel::Tk], true),
                'enable_bk' => in_array($level, [SchoolLevel::Smp, SchoolLevel::Sma], true),
                'allow_student_login' => in_array($level, [SchoolLevel::Smp, SchoolLevel::Sma], true),
            ],
            'is_active' => true,
        ];
    }
}
