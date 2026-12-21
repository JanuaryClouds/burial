<x-slot:pageTitle>Edit Client</x-slot:pageTitle>
<x-slot:pageSubTitle>Funeral Assistance System | CSWDO Taguig</x-slot:pageSubTitle>

<x-card>
	<div class="d-flex flex-column gap-4">
		{{-- start::Basic Information --}}
		@include('client.partials.basic-information')
		{{-- end::Basic Information --}}

		<div class="separator separator-dashed my-4"></div>

		{{-- start::Address --}}
		@include('client.partials.address')
		{{-- end::Address --}}

		<div class="separator separator-dashed my-4"></div>

		{{-- start::Social Information --}}
		@include('client.partials.social-information')
		{{-- end::Social Information --}}
	</div>
	<x-slot:footer class="responsive-actions">
		<a wire:navigate href="{{ route('client.show', $client) }}"
			class="btn btn-sm btn-light"
			role="button">
			<x-icon.font-awesome class="fa-xmark" />
			<span>Cancel</span>
		</a>
		<x-button class="btn-sm btn-success"
			wire:click="save"
			wire:loading.attr="disabled">
			<x-icon.font-awesome class="fa-floppy-disk" />
			<span>Update as Draft</span>
		</x-button>
	</x-slot:footer>
</x-card>
