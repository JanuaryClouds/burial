<x-slot:pageTitle>{{ $application->tracking_no }} | Create Recommendation</x-slot:pageTitle>
<x-slot:pageSubTitle>Funeral Assistance System | CSWDO Taguig</x-slot:pageSubTitle>

<div data-status-loading="save" class="d-flex flex-column gap-6">
	<div class="row">
		<div class="col-12 col-lg-8">
			{{-- Application Summary to help the social worker write the recommendation --}}
			<x-card>
				<x-slot:header>Application Summary</x-slot:header>
				<livewire:application.summary :application="$application"
					defer />
				<x-slot:footer class="responsive-actions">
					<a wire:navigate href="{{ route('application.show', $application) }}"
						class="btn btn-sm btn-light">
						<x-icon.font-awesome class="fa-up-right-from-square" />
						<span>Show Application</span>
					</a>
					<a wire:navigate href="{{ route('client.show', $application->client) }}"
						class="btn btn-sm btn-light">
						<x-icon.font-awesome class="fa-up-right-from-square" />
						<span>Show Client</span>
					</a>
					<a wire:navigate href="{{ route('beneficiary.show', $application->beneficiary) }}"
						class="btn btn-sm btn-light">
						<x-icon.font-awesome class="fa-up-right-from-square" />
						<span>Show Beneficiary</span>
					</a>
				</x-slot:footer>
			</x-card>
		</div>
		<div class="col-12 col-lg-4">
			{{-- Assessment to help the social worker write the recommendation --}}
			<x-card>
				<x-slot:header>Assessment</x-slot:header>
				<livewire:assessment.show :assessment="$application->assessment"
					defer />
			</x-card>
		</div>
	</div>
	<div class="row">
		<div class="col-12 col-lg-6">
			{{-- Previous Recommendation --}}
			<x-card>
				<x-slot:header>Previous Recommendation</x-slot:header>
				@if ($application->currentRecommendation())
					<livewire:recommendation.show :recommendation="$application->currentRecommendation()" :key="'recommendation-' . $application->current_recommendation_uuid"
						defer />
				@else
					<div class="d-flex flex-center flex-column h-200px gap-5">
						<x-icon.font-awesome class="fa-box-open fs-2" />
						<p class="fs-6 text-muted">No Recommendation</p>
					</div>
				@endif
			</x-card>
		</div>
		<div class="col-12 col-lg-6">
			<x-card>
				<x-slot:header>Create Recommendation</x-slot:header>
				@if (!$createNew)
					<x-alert>
						<x-slot:icon>
							<x-icon.font-awesome class="fa-circle-plus fs-2" />
						</x-slot:icon>
						@if ($application->recommendations->count() > 0)
							Need to change the recommendation?
						@else
							Create a recommendation
						@endif
						<x-slot:options>
							<x-button wire:click="$set('createNew', true)"
								class="btn btn-sm btn-primary">
								<x-icon.font-awesome class="fa-plus" />
								<span>Create New Recommendation</span>
							</x-button>
						</x-slot:options>
					</x-alert>
				@endif
				@if ($createNew)
					<x-form.select name="form.funeralAssistanceTypeUuid"
						wire:model.live='form.funeralAssistanceTypeUuid'
						:options="$funeralAssistanceTypes"
						label="Funeral Assistance Type"
						:required="true" />
					<x-form.select name="form.workflowUuid" wire:model="form.workflowUuid" :options="$workflows"
                        :selected="$form->workflowUuid" label="Assigned Workflow Version" required />
                    <p class="text-muted small">The assistance type suggests a workflow. You can choose another available workflow. Saving a new recommendation restarts processing and preserves previous history.</p>
                    @if ($form->funeralAssistanceTypeUuid)
						<x-form.input name="form.amountExtended"
							wire:model.live.blur='form.amountExtended'
							label="Amount to Extend"
							required
							type="number" />
					@endif
					@if ($form->amountExtended)
						<x-form.select name="form.modeOfAssistanceId"
							wire:model.live='form.modeOfAssistanceId'
							:options="$modeOfAssistances"
							label="Mode of Assistance"
							:required="true" />
					@endif
					@if ($form->funeralAssistanceTypeUuid && $form->workflowUuid && $form->modeOfAssistanceId && $form->amountExtended)
						<x-slot:footer class="responsive-actions">
							@if ($createNew)
								<x-button wire:click="$set('createNew', false)"
									class="btn-sm btn-light">
									<x-icon.font-awesome class="fa-xmark" />
									<span>Cancel</span>
								</x-button>
							@endif
							<x-button wire:click='save'
								wire:loading.attr='disabled'
								class="btn-sm btn-success">
								<i class="fa-solid fa-floppy-disk"></i>
								<span>Save</span>
							</x-button>
						</x-slot:footer>
					@endif
				@endif
			</x-card>
		</div>
	</div>
</div>
