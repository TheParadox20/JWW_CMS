@props([
    'url',
    'title',
    'text' => null,
    'label' => null,
])

{{-- Enabled by resources/js/app.js: uses the device's share sheet, or copies the link where that is unavailable. --}}
<button type="button" {{ $attributes->class(['share-button']) }} data-share-url="{{ $url }}" data-share-title="{{ $title }}" @if ($text) data-share-text="{{ $text }}" @endif disabled>
    <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 15V3m-4 4 4-4 4 4M5 13v7h14v-7"/></svg><span data-share-label>Share</span>@if ($label)<span class="sr-only"> {{ $label }}</span>@endif
</button>
<span class="sr-only" role="status" data-share-status></span>
