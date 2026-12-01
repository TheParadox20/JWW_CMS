@props([
    'title' => 'Jacqueline Wanjiku Waihenya | Advancing Sustainable Justice',
    'description' => null,
    'bodyClass' => null,
    'current' => null,
])

<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="theme-color" content="#faf9f6" />
        @if ($description)
            <meta name="description" content="{{ $description }}" />
        @endif
        <title>{{ $title }}</title>
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48" />
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />
        <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}" />
        <link rel="manifest" href="{{ asset('site.webmanifest') }}" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body @class([$bodyClass])>
        <x-site.header :current="$current" />

        <main @if ($current === 'home') id="home" @endif>
            {{ $slot }}
        </main>

        <x-site.footer :current="$current" />
    </body>
</html>
