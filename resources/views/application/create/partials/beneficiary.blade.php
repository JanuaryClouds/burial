<x-card>
	<x-slot:header>Selected Beneficiary</x-slot:header>
	@if ($beneficiaryUuid)
		<livewire:beneficiary.show :uuid="$beneficiaryUuid"
			defer />
		<x-slot:footer class="responsive-actions">
			@if ($beneficiaryUuid)
				<a wire:navigate href="{{ route('beneficiary.edit', $beneficiaryUuid) }}"
					class="btn btn-sm btn-light">
					<x-icon.font-awesome class="fa-pencil" />
					<span>Edit Beneficiary Draft</span>
				</a>
			@endif
			<x-button wire:click="$set('beneficiaryUuid', '')"
				wire:loading.attr='disabled'
				class="btn-sm btn-danger">
				<x-icon.font-awesome class="fa-xmark" />
				<span>Unselect Beneficiary Draft</span>
			</x-button>
		</x-slot:footer>
	@else
		<x-form.select wire:model.live="beneficiaryUuid"
			name="beneficiaryUuid"
			label="Draft Beneficiary Draft"
			:required="true"
			:selected="session('beneficiary_uuid') ?? null"
			:options="$beneficiaryOptions ?? []" />
		<x-alert>
			<x-slot:icon>
				<x-icon.font-awesome class="fa-box-open fs-2" />
			</x-slot:icon>
			No Beneficiary Selected
			<x-slot:options>
				<a wire:navigate href="{{ route('beneficiary.create') }}"
					class="btn btn-sm btn-primary"
					role="button">
					<x-icon.font-awesome class="fa-up-right-from-square" />
					<span>Draft a New Beneficiary</span>
				</a>
			</x-slot:options>
		</x-alert>
	@endif
</x-card>
