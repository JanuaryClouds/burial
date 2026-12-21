<div data-status-loading="submit">
    @if ($workflowLabel)
        <div class="alert {{ $paused ? 'alert-warning' : 'alert-info' }}">
            Assigned workflow: <strong>{{ $workflowLabel }}</strong>.
            @if ($paused)
                Stage processing is paused. Wait for this version to resume or create a new recommendation to restart on an available workflow.
            @endif
        </div>
    @endif
    @foreach (['toStageUuid', 'reason', 'recommendation_uuid', 'date_in', 'date_out'] as $errorField)
        @error($errorField) <div class="text-danger mb-3">{{ $message }}</div> @enderror
    @endforeach
	@if ($showForm)
		<x-card>
			<x-slot:header>
				Log Processing
			</x-slot:header>
			{{-- start::Date In --}}
			<div class="row g-3 responsive-date-row">
				<div class="col-12 col-sm-4">
					<x-button wire:click="setDateInToNow"
						wire:loading.remove
						class="btn-primary">
						<x-icon.font-awesome class="fa-calendar-check" />
						<span>Date In</span>
					</x-button>
				</div>
				<div class="col-12 col-sm-8">
					<x-form.input wire:model.live='dateIn'
						name="dateIn"
						required
						readonly
						type="datetime-local"
						step="1" />
				</div>
			</div>
			{{-- end::Date In --}}
			@if ($dateIn)
				<div class="separator separator-dashed my-4"></div>
				{{-- Extra fields --}}

				{{-- start::Stage selector --}}
				<x-form.select :options="$stages->pluck('name', 'uuid')"
					wire:model.live='toStageUuid'
					wire:loading.remove
					name="toStageUuid"
					label="Target Stage"
					required />
				{{-- end::Stage selector --}}
                @error('customValues') <div class="text-danger">{{ $message }}</div> @enderror
                @foreach ($customFields as $field)
                    <div wire:key="processing-field-{{ $field['uuid'] }}" x-data="{ revealed: false }">
                        <x-form.input :name="'customValues.' . $field['uuid']" :label="$field['label']"
                            :type="$field['input_type']" :required="$field['required']"
                            x-bind:type="revealed ? 'text' : '{{ $field['input_type'] }}'"
                            :help-text="$field['help_text'] ?? false"
                            wire:model="customValues.{{ $field['uuid'] }}"
                            :step="$field['input_type'] === 'number' ? 'any' : null"
                            :maxlength="in_array($field['input_type'], ['text', 'password']) ? 255 : null"
                            autocomplete="off">
                            @if ($field['input_type'] === 'password')
                                <x-slot:append>
                                    <button type="button" class="btn btn-light-primary d-inline-flex align-items-center gap-1"
                                        x-on:click="revealed = !revealed"
                                        x-bind:aria-pressed="revealed"
                                        aria-controls="customValues.{{ $field['uuid'] }}"
                                        aria-label="Toggle visibility of {{ $field['label'] }}">
                                        <i class="fa-solid p-0 m-0" aria-hidden="true"
                                            x-bind:class="revealed ? 'fa-eye-slash' : 'fa-eye'"></i>
                                        <span x-text="revealed ? 'Hide' : 'Show'">Show</span>
                                    </button>
                                </x-slot:append>
                            @endif
                        </x-form.input>
                    </div>
                @endforeach
				@if ($toStageUuid && $toStageUuid !== $application->toStage()?->uuid)
					{{-- start::Reason --}}
					<x-form.textarea wire:model='reason'
						wire:loading.remove
						required
						name="reason"
						label="Reason" />
					{{-- end::Reason --}}
				@endif
			@endif
			@if ($toStageUuid)
				<div class="separator separator-dashed my-4"></div>
				{{-- start::Date Out --}}
				<div class="row g-3 responsive-date-row">
					<div class="col-12 col-sm-4">
						<x-button wire:click="setDateOutToNow"
							wire:loading.remove
							class="btn-primary">
							<x-icon.font-awesome class="fa-calendar-check" />
							<span>Date Out</span>
						</x-button>
					</div>
					<div class="col-12 col-sm-8">
						<x-form.input wire:model.live='dateOut'
							name="dateOut"
							readonly
							type="datetime-local"
							step="1" />
					</div>
				</div>
				{{-- end::Date Out --}}
				{{-- start::Remarks --}}
				<div class="row">
					<div class="col-12">
						<x-form.textarea wire:model.live="remarkForm.content"
							name="remarkForm.content"
							label="Remarks" />
					</div>
				</div>
				{{-- end::Remarks --}}
			@endif
			@if ($dateOut)
				<x-slot:footer>
					<x-button wire:click="submit"
						wire:loading.remove
						class="btn-sm btn-success">
						<x-icon.font-awesome class="fa-floppy-disk" />
						<span>Save</span>
					</x-button>
				</x-slot:footer>
			@endif
		</x-card>
	@else
		<x-card.unauthorized>
			<x-slot:header>
				Log Processing
			</x-slot:header>
			<x-icon.font-awesome class="fa-lock fs-4" />
			<p class="fs-5 fw-semibold">
				@if ($application->referral)
					Application has been referred
				@endif
				@if ($application->cancellation)
					Application has been cancelled
				@endif
			</p>
		</x-card.unauthorized>
	@endif
</div>
