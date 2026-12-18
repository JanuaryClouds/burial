@props(['id', 'label', 'instructions'])

@php
	$field = $attributes->wire('model')->value();
	$errorId = $id . '-error';
	$instructionsId = $id . '-instructions';
@endphp

<div>
	<label for="{{ $id }}" class="form-label fw-semibold">{{ $label }}</label>
	<p id="{{ $instructionsId }}" class="form-text mb-2">{{ $instructions }}</p>
	<input id="{{ $id }}" type="file"
		accept="image/jpeg,image/png,image/webp"
		class="form-control"
		aria-describedby="{{ $instructionsId }}{{ $errors->has($field) ? ' ' . $errorId : '' }}"
		@if ($errors->has($field)) aria-invalid="true" @endif
		{{ $attributes }}>

	<div role="alert">
		@error($field)
			<p id="{{ $errorId }}" class="text-danger mt-2">{{ $message }}</p>
		@enderror
	</div>
</div>
