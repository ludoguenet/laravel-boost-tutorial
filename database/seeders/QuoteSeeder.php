<?php

namespace Database\Seeders;

use App\Models\Quote;
use Illuminate\Database\Seeder;

class QuoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $quotes = [
            'The only way to do great work is to love what you do.',
            'Simplicity is the soul of efficiency.',
            'Code is like humor. When you have to explain it, it’s bad.',
        ];

        foreach ($quotes as $quoteText) {
            Quote::query()->create(['text' => $quoteText]);
        }
    }
}
