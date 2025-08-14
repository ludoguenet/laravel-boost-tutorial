<?php

namespace App\Http\Controllers;

use App\Http\Requests\QuoteSearchRequest;
use App\Models\Quote;
use Illuminate\View\View;

class QuoteController extends Controller
{
    /**
     * Display a list of quotes with optional search.
     */
    public function index(QuoteSearchRequest $request): View
    {
        $validated = $request->validated();

        $query = Quote::query();

        if (! empty($validated['q'])) {
            $search = $validated['q'];
            $query->where('text', 'like', "%{$search}%");
        }

        $quotes = $query->latest('id')->paginate(10)->withQueryString();

        return view('quotes', [
            'quotes' => $quotes,
            'q' => $validated['q'] ?? '',
        ]);
    }

    /**
     * Display a random quote.
     */
    public function random(): View
    {
        $quote = Quote::query()->inRandomOrder()->firstOrFail();

        return view('quote', ['quote' => $quote]);
    }
}
