<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Random Quote</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen flex items-center justify-center bg-[#FDFDFC] dark:bg-[#0a0a0a]">
        <main class="max-w-xl mx-auto p-8 text-center">
            <blockquote class="text-2xl font-medium text-[#1b1b18] dark:text-[#EDEDEC]">“{{ $quote->text }}”</blockquote>
            <div class="mt-6 flex items-center justify-center gap-6">
                <a href="{{ route('quote.random') }}" class="underline underline-offset-4 text-[#f53003] dark:text-[#FF4433]">Show another</a>
                <a href="{{ route('quotes.index') }}" class="underline underline-offset-4 text-[#f53003] dark:text-[#FF4433]">Browse all</a>
            </div>
        </main>
    </body>
    </html>
