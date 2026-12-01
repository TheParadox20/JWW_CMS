@props([
    'title' => 'Jacqueline Wanjiku Waihenya | Advancing Sustainable Justice',
    'description' => null,
    'bodyClass' => null,
    'current' => null,
    'shareTitle' => null,
    'shareImage' => null,
    'shareImageAlt' => null,
    'shareType' => 'website',
    'canonicalUrl' => null,
    'publishedAt' => null,
])

@php
    $canonicalUrl ??= url()->current();
    $shareTitle ??= $title;
    $shareImage ??= asset('assets/og-image.jpg');
    $shareImageAlt ??= 'HOPE poster featuring an illustration of Jacqueline Wanjiku Waihenya';
@endphp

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
        <link rel="canonical" href="{{ $canonicalUrl }}" />

        {{-- Link previews (WhatsApp, Facebook, LinkedIn, X). Crawlers read these without running JavaScript. --}}
        <meta property="og:site_name" content="Jacqueline Wanjiku Waihenya" />
        <meta property="og:locale" content="en_KE" />
        <meta property="og:type" content="{{ $shareType }}" />
        <meta property="og:url" content="{{ $canonicalUrl }}" />
        <meta property="og:title" content="{{ $shareTitle }}" />
        @if ($description)
            <meta property="og:description" content="{{ $description }}" />
        @endif
        <meta property="og:image" content="{{ $shareImage }}" />
        <meta property="og:image:alt" content="{{ $shareImageAlt }}" />
        @if ($publishedAt)
            <meta property="article:published_time" content="{{ $publishedAt->toIso8601String() }}" />
        @endif
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:site" content="@@WaihenyaJW" />
        <meta name="twitter:title" content="{{ $shareTitle }}" />
        @if ($description)
            <meta name="twitter:description" content="{{ $description }}" />
        @endif
        <meta name="twitter:image" content="{{ $shareImage }}" />
        <meta name="twitter:image:alt" content="{{ $shareImageAlt }}" />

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
