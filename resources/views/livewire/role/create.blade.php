<div class="d-flex flex-column gap-6">
	<x-form.input wire:model.live.blur='form.name'
		name="form.name"
		label="Role Name"
		:required="true" />
	<div class="row">
		@foreach ($permissions as $permissionKey => $permissionLabel)
			<div class="col-12 col-lg-4">
				<x-form.check :name="'form.permissions.' . $permissionKey"
					wire:model="form.permissions.{{ $permissionKey }}"
					wire:key="{{ $permissionKey }}"
					:value="$permissionKey"
					:label="$permissionLabel" />
			</div>
		@endforeach
	</div>
	<div class="d-flex justify-content-end align-items-center gap-4 responsive-actions">
		<a href="{{ route('role.index') }}"
			class="btn btn-sm btn-light">
			<x-icon.font-awesome class="fa-xmark" />
			<span>Cancel</span>
		</a>
		<x-button class="btn-sm btn-success"
			wire:click='save'>
			<x-icon.font-awesome class="fa-floppy-disk" />
			<span>Save</span>
		</x-button>
	</div>
</div>
