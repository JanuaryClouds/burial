@extends('layouts.app')

@section('content')
    <x-card>
        <x-slot:header><h2 class="h4 mb-0">Rate the Burial Assistance service</h2></x-slot:header>

        @if (session('feedback_submitted'))
            <p class="alert alert-success" role="status">Thank you. Your feedback has been saved.</p>
        @endif

        <form method="POST" action="{{ route('client.feedback.store') }}">
            @csrf
            <input type="hidden" name="submission_id" value="{{ $submissionId }}">

            <fieldset class="mb-6" aria-describedby="rating-hint{{ $errors->has('rating') ? ' rating-error' : '' }}">
                <legend class="form-label">Overall rating (required)</legend>
                <p id="rating-hint" class="text-muted">1 is very dissatisfied and 5 is very satisfied.</p>
                <div class="d-flex flex-wrap gap-5">
                    @foreach (range(1, 5) as $rating)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="rating" id="rating-{{ $rating }}"
                                value="{{ $rating }}" required
                                @checked(in_array(old('rating'), [$rating, (string) $rating], true))>
                            <label class="form-check-label" for="rating-{{ $rating }}">{{ $rating }}</label>
                        </div>
                    @endforeach
                </div>
                @error('rating')
                    <p id="rating-error" class="text-danger mt-2 mb-0">{{ $message }}</p>
                @enderror
            </fieldset>

            <div class="mb-6">
                <label for="feedback-comment" class="form-label">Comment (optional)</label>
                <p id="feedback-comment-hint" class="text-muted mb-2">Please leave out account numbers or other personal details.</p>
                <textarea id="feedback-comment" name="comment" class="form-control" rows="4"
                    maxlength="{{ $commentLimit }}"
                    aria-describedby="feedback-comment-hint{{ $errors->has('comment') ? ' feedback-comment-error' : '' }}">{{ $previousComment }}</textarea>
                @error('comment')
                    <p id="feedback-comment-error" class="text-danger mt-2 mb-0">{{ $message }}</p>
                @enderror
            </div>

            <div class="d-flex flex-wrap gap-3 align-items-center">
                <button class="btn btn-primary" type="submit">Submit feedback</button>
                <a class="btn btn-light" href="{{ route('client.help') }}">Back to Help</a>
            </div>
        </form>
    </x-card>
@endsection
