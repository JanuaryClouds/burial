<x-form.textarea name="question" label="Question" required wire:model="form.question" maxlength="500" />
@error('form.question')
    <p class="text-danger" role="alert">{{ $message }}</p>
@enderror

<x-form.textarea name="answer" label="Answer" required wire:model="form.answer" maxlength="10000" />
@error('form.answer')
    <p class="text-danger" role="alert">{{ $message }}</p>
@enderror
