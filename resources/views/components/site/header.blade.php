@props(['current' => null])

@php
    $isHome = $current === 'home';
    $homeUrl = $isHome ? '' : route('home');
@endphp

<header @class(['site-header', 'editorial-header' => ! $isHome])>
    <x-site.brand :href="$isHome ? '#home' : route('home')" />
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav"><span></span><span></span><span class="sr-only">Toggle navigation</span></button>
    <nav id="site-nav" class="site-nav" aria-label="Main navigation">
        <a href="{{ $homeUrl }}#about">About</a><a href="{{ $homeUrl }}#work">Areas of focus</a><a href="{{ $homeUrl }}#vision">The vision</a><a href="{{ route('blogs.index') }}" @if (in_array($current, ['blogs', 'blog'])) aria-current="page"@endif>Blog</a><a href="{{ route('videos') }}" @if ($current === 'videos') aria-current="page"@endif>Videos</a>
        <a class="nav-cta" href="{{ $homeUrl }}#connect">The journey</a>
    </nav>
</header>
