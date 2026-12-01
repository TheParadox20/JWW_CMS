@props(['article'])

<div class="paper-running-head"><span>{{ $article->running_head }}</span>@if ($article->isOpenLetter())<time datetime="{{ $article->published_at->toDateString() }}">{{ Str::upper($article->published_at->format('j F Y')) }}</time>@endif</div>
