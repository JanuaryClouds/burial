@extends('layouts.app')
@section('content')
	<x-card>
		<x-slot:header>{{ $beneficiary->fullname() }}</x-slot:header>
		<livewire:beneficiary.show :beneficiary="$beneficiary" />
		<x-slot:footer class="responsive-actions">
			<a wire:navigate href="{{ route('beneficiary.index') }}"
				class="btn btn-sm btn-light">
				<i class="fa-solid fa-arrow-left"></i>
				<span>Back</span>
			</a>
			@can('update', [\App\Models\Beneficiary::class, $beneficiary])
				<a wire:navigate href="{{ route('beneficiary.edit', $beneficiary) }}"
					class="btn btn-sm btn-light">
					<i class="fa-solid fa-pencil"></i>
					<span>Edit</span>
				</a>
			@endcan
			@if ($beneficiary->application)
				<a wire:navigate href="{{ route('application.show', $beneficiary->application) }}"
					class="btn btn-sm btn-info">
					<x-icon.font-awesome class="fa-external-link" />
					<span>Application {{ $beneficiary->application->tracking_no }}</span>
				</a>
			@endif
		</x-slot:footer>
	</x-card>

	<x-card>
		<x-slot:header>Family Composition</x-slot:header>
		<livewire:beneficiary.family.index :beneficiary="$beneficiary"
			defer />
	</x-card>
@endsection
