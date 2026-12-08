<?php

namespace Database\Factories;

use App\Models\QrToken;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<QrToken>
 */
class QrTokenFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'token' => Str::random(40),
            'owner_type' => Student::class,
            'owner_id' => Student::factory(),
            'label' => 'Kartu Pelajar Utama',
            'expires_at' => null,
            'revoked_at' => null,
        ];
    }
}
