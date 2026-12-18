<?php

namespace Database\Factories;

use App\Models\CitizenFeedback;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CitizenFeedback>
 */
class CitizenFeedbackFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['citizen_uuid' => Str::uuid()->toString()]),
            'submission_id' => Str::uuid()->toString(),
            'rating' => fake()->numberBetween(1, 5),
            'comment' => null,
        ];
    }
}
