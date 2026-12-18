<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('local', 'testing')) {
            Faq::withTrashed()->firstOrCreate(
                ['question' => 'Where can I see the status of my application?'],
                ['answer' => 'Sign in, then open your application from the dashboard to see its status.'],
            );
        }
    }
}
