<?php

use App\Models\Quote;

it('shows quotes index and can search', function () {
    Quote::factory()->create(['text' => 'Laravel makes PHP delightful']);
    Quote::factory()->create(['text' => 'Rust ownership model']);

    $this->get(route('quotes.index'))
        ->assertSuccessful()
        ->assertSee('Quotes')
        ->assertSee('Laravel makes PHP delightful')
        ->assertSee('Rust ownership model');

    $this->get(route('quotes.index', ['q' => 'Laravel']))
        ->assertSuccessful()
        ->assertSee('Laravel makes PHP delightful')
        ->assertDontSee('Rust ownership model');
});

it('shows random quote', function () {
    Quote::factory()->create(['text' => 'Hello world quote']);

    $this->get(route('quote.random'))
        ->assertSuccessful()
        ->assertSee('Hello world quote');
});
