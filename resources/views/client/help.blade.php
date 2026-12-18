@extends('layouts.app')

@section('content')
    <x-faq-list :faqs="$faqs" />

    <x-card>
        <x-slot:header><h2 class="h4 mb-0">Contact CSWDO</h2></x-slot:header>

        <p class="mb-0">
            For help with Burial Assistance, email <a href="mailto:{{ $email }}">{{ $email }}</a>.
        </p>
    </x-card>

    @can('submit-citizen-feedback')
        <x-card>
            <x-slot:header><h2 class="h4 mb-0">Feedback</h2></x-slot:header>

            <p>Tell us about your experience with the Burial Assistance service.</p>
            <a class="btn btn-light-primary" href="{{ route('client.feedback.create') }}">Give feedback</a>
        </x-card>
    @endcan
@endsection
