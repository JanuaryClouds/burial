<div class="d-flex flex-column gap-6">
    <x-form.input wire:model.live.blur='form.name' name="form.name" label="Name of Mode Of Assistance" :required="true" />
    <div class="d-flex justify-content-end align-items-center gap-4 responsive-actions">
        <a href="{{ route('mode_of_assistances.index') }}" class="btn btn-sm btn-light">
            <x-icon.font-awesome class='fa-arrow-left' />
            <span>Back</span>
        </a>
        <x-button wire:click='save' class="btn-sm btn-success">
            <x-icon.font-awesome class="fa-floppy-disk" />
            <span>Save</span>
        </x-button>
    </div>
</div>
