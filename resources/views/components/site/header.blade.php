@props(['current' => null])

@php
    $isHome = $current === 'home';
    $homeUrl = $isHome ? '' : route('home');
@endphp

<header @class(['site-header', 'editorial-header' => ! $isHome])>
    <a class="brand" href="{{ $isHome ? '#home' : route('home') }}" aria-label="Jacqueline Wanjiku Waihenya, home">
        <span class="brand-mark">JW<span>.</span></span>
        <span class="brand-name"><span>JACQUELINE WANJIKU</span><span class="brand-surname" aria-hidden="true"><span>W</span><span>A</span><span>I</span><span>H</span><span>E</span><span>N</span><span>Y</span><span>A</span></span></span>
    </a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav"><span></span><span></span><span class="sr-only">Toggle navigation</span></button>
    <nav id="site-nav" class="site-nav" aria-label="Main navigation">
        <a href="{{ $homeUrl }}#about">About</a><a href="{{ $homeUrl }}#work">Areas of focus</a><a href="{{ $homeUrl }}#vision">The vision</a><a href="{{ route('blogs.index') }}" @if (in_array($current, ['blogs', 'blog'])) aria-current="page"@endif>Blog</a><a href="{{ route('videos') }}" @if ($current === 'videos') aria-current="page"@endif>Videos</a>
        <a class="nav-cta" href="{{ $homeUrl }}#connect">The journey</a>
    </nav>
</header>
