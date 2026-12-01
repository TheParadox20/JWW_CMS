@props(['label', 'button'])

<div class="comment-composer">
    <label><span class="sr-only">{{ $label }}</span><textarea rows="2" placeholder="{{ $label }}"></textarea></label>
    <button type="button" disabled>{{ $button }}</button>
</div>
