@extends('layouts.app')
@section('content')
	<x-card>
		<x-slot:header>{{ $client->fullname() }}</x-slot:header>
		<livewire:client.show :client="$client" />
		<x-slot:footer class="responsive-actions">
			<a wire:navigate href="{{ route('client.index') }}"
				class="btn btn-sm btn-light">
				<x-icon.font-awesome class="fa-arrow-left" />
				<span>Back</span>
			</a>
			@can('update', [\App\Models\Client::class, $client])
				<a wire:navigate href="{{ route('client.edit', $client) }}"
					class="btn btn-sm btn-light">
					<x-icon.font-awesome class="fa-pencil" />
					<span>Edit</span>
				</a>
			@endcan
            @php($recordApplication = $client->application ?? $client->claimantAssignments->first()?->application)
			@if ($recordApplication)
				<a wire:navigate href="{{ route('application.show', $recordApplication) }}"
					class="btn btn-sm btn-info">
					<x-icon.font-awesome class="fa-external-link" />
					<span>Application {{ $recordApplication->tracking_no }}</span>
				</a>
			@endif
		</x-slot:footer>
	</x-card>
@endsection
