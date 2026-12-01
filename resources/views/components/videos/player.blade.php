@props(['video'])

<video controls preload="metadata" playsinline @if ($video->posterAsset) poster="{{ $video->posterAsset->url }}" @endif aria-label="{{ $video->accessible_label ?? $video->title }}"><source src="{{ $video->videoAsset->url }}" type="{{ $video->videoAsset->mime_type ?? 'video/mp4' }}" />Your browser does not support embedded video. <a href="{{ $video->videoAsset->url }}">Download {{ $video->title }}.</a></video>
