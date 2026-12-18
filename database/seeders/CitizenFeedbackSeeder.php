<?php

namespace Database\Seeders;

use App\Models\CitizenFeedback;
use Illuminate\Database\Seeder;

class CitizenFeedbackSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (app()->environment('local', 'testing')) {
            CitizenFeedback::factory()->create([
                'rating' => 4,
                'comment' => 'Sample feedback for local testing.',
            ]);
        }
    }
}
