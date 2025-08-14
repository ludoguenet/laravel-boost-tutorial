<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\View\View;

class QuoteController extends Controller
{
    /**
     * Display a random quote.
     */
    public function random(): View
    {
        $quote = Quote::query()->inRandomOrder()->firstOrFail();

        return view('quote', ['quote' => $quote]);
    }
}
