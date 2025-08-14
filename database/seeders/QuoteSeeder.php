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
            'Code is like humor. When you have to explain it, it\'s bad.',
            'Programs must be written for people to read, and only incidentally for machines to execute.',
            'First, solve the problem. Then, write the code.',
            'Talk is cheap. Show me the code.',
            'Make it work, make it right, make it fast.',
            'Any fool can write code that a computer can understand. Good programmers write code that humans can understand.',
            'Premature optimization is the root of all evil.',
            'Simplicity is prerequisite for reliability.',
            'Controlling complexity is the essence of computer programming.',
            'One of my most productive days was throwing away 1,000 lines of code.',
            'Code never lies, comments sometimes do.',
            'The best error message is the one that never shows up.',
            'Move fast and break things. Unless you are breaking stuff, you are not moving fast enough.',
            'If you can\'t measure it, you can\'t improve it.',
            'It\'s not a bug; it\'s an undocumented feature.',
            'Simplicity carried to the extreme becomes elegance.',
            'The purpose of software engineering is to control complexity, not to create it.',
            'Before software can be reusable it first has to be usable.',
        ];

        foreach ($quotes as $quoteText) {
            Quote::query()->create(['text' => $quoteText]);
        }
    }
}
