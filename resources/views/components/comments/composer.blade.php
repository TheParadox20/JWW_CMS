@props([
    'action',
    'formKey',
    'label',
    'button',
    'parentId' => null,
])

@php
    $isSubmittedForm = old('form') === $formKey;
    $nameId = "{$formKey}-name";
    $bodyId = "{$formKey}-body";
@endphp

<form class="comment-composer" id="{{ $formKey }}" method="POST" action="{{ $action }}">
    @csrf
    <input type="hidden" name="form" value="{{ $formKey }}" />
    @if ($parentId)
        <input type="hidden" name="parent_id" value="{{ $parentId }}" />
    @endif
    @if ($isSubmittedForm && $errors->any())
        <ul class="comment-errors" role="alert">
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    @endif
    <label for="{{ $nameId }}"><span class="sr-only">Your name</span><input id="{{ $nameId }}" type="text" name="author_name" placeholder="Your name" required maxlength="80" autocomplete="name" value="{{ $isSubmittedForm ? old('author_name') : '' }}" /></label>
    <label for="{{ $bodyId }}"><span class="sr-only">{{ $label }}</span><textarea id="{{ $bodyId }}" name="body" rows="2" placeholder="{{ $label }}" required maxlength="2000">{{ $isSubmittedForm ? old('body') : '' }}</textarea></label>
    <button type="submit">{{ $button }}</button>
</form>
