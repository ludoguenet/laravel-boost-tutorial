<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Quotes</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC]">
        <main class="max-w-3xl mx-auto p-6">
            <header class="flex items-center justify-between gap-4">
                <h1 class="text-2xl font-semibold">Quotes</h1>
                <a href="{{ route('quote.random') }}" class="underline underline-offset-4 text-[#f53003] dark:text-[#FF4433]">Random</a>
            </header>

            <form method="GET" action="{{ route('quotes.index') }}" class="mt-6">
                <div class="flex gap-3">
                    <input
                        type="text"
                        name="q"
                        value="{{ $q }}"
                        placeholder="Search quotes..."
                        class="w-full rounded-md border border-black/10 bg-white/80 dark:bg-white/5 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#f53003] dark:focus:ring-[#FF4433]"
                    />
                    <button type="submit" class="rounded-md bg-[#f53003] dark:bg-[#FF4433] text-white px-4 py-2">Search</button>
                </div>
            </form>

            <section class="mt-8 space-y-6">
                @forelse ($quotes as $quote)
                    <blockquote class="text-lg leading-relaxed">“{{ $quote->text }}”</blockquote>
                @empty
                    <p class="opacity-70">No quotes found.</p>
                @endforelse
            </section>

            <div class="mt-8">
                {{ $quotes->links() }}
            </div>
        </main>
    </body>
    </html>
