@extends('layouts.app')
@section('content')
	<livewire:application.create />
@endsection

@push('scripts')
	<script data-navigate-once nonce="{{ $nonce ?? '' }}" src="{{ asset('js/application-document-uploads.js') }}" defer></script>
@endpush
