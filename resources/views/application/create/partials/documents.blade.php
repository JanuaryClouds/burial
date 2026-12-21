<x-card>
    @if ($skipImages)
        <p class="alert alert-info">Images are optional and will not be stored in this local/testing environment because the fileserver mock is disabled.</p>
    @endif
	<x-slot:header>Documents</x-slot:header>
	@if ($clientUuid && $beneficiaryUuid && $relationshipId)
		<div class="d-flex flex-column gap-4">
			<x-callout class="bg-info-subtle border-info">
				<x-slot:icon>
					<x-icon.font-awesome class="fa-exclamation-circle text-info" />
				</x-slot:icon>
				<div class="text-info">
					During the interview, please bring hard copies of the documents you have submitted as soft copies.
				</div>
			</x-callout>
			<div class="row">
				<div role="alert">
					@error('images')
						<p class="text-danger">{{ $message }}</p>
					@enderror
				</div>
				@foreach ($applicableDocuments as $document)
					@php

						$displayName = $document['name'];

						if ($document['for_muslim']) {
						    $displayName .= ' (For Muslim Citizen Only)';
						}

						$nameKey = $document->uploadKey();
						$inputId = 'application-document-' . $document->id;

						$model = "images.{$nameKey}";
						$image = data_get($images, $nameKey);

						$selected = $image instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
						$preview = $selected && ! $errors->has($model) && $image->isPreviewable() ? $image->temporaryUrl() : null;
						$requirement = match (true) {
						    $skipImages => 'Optional in this environment. Files will not be stored.',
						    isset($savedDocuments[$document->id]) => $displayName . ' is saved with this draft. Leave this field empty to reuse the saved document.',
						    ! $document->is_required => 'Optional.',
						    $preview !== null => 'Required. File selected for submission.',
						    default => 'Required. Select a file before submitting.',
						};
					@endphp

					<div wire:key="{{ $inputId }}" data-document-upload data-document-name="{{ $displayName }}"
						class="col-12 col-md-6 d-flex flex-column gap-4 {{ $document['for_muslim'] ? 'muslim-requirements' : '' }}">
						<x-form.image :id="$inputId" :wire:model="$model" :label="$displayName"
							:instructions="$requirement . ' JPEG, PNG, or WebP, up to 10 MiB.'" />
						<p wire:ignore role="status" aria-atomic="true" data-document-upload-status class="form-text mb-0"></p>
						<div
							class="d-flex justify-content-center w-100 h-100 px-4 py-3 border-2 border-dashed border-gray-200 rounded bg-gray-100"
							style="max-height: 300px;">
							@if ($preview)
								<img src="{{ $preview }}"
									alt="{{ $displayName }}"
									class="img-thumbnail object-fit-contain"
									style="max-width: 100%; max-height: 300px;" />
							@else
								<p class="fs-6 text-muted text-uppercase mb-0 fw-semibold align-self-center">Preview Here</p>
							@endif
						</div>
						@if ($selected)
							<span class="align-self-center">
								<x-button type="button" data-remove-document-upload="{{ $nameKey }}"
									aria-label="Remove {{ $displayName }}"
									class="btn-sm btn-danger">
									<x-icon.font-awesome class="fa-trash" aria-hidden="true" />
									<span>Remove</span>
								</x-button>
							</span>
						@endif
						<div class="separator separator-dashed my-4"></div>
					</div>
				@endforeach
			</div>
		</div>
	@else
		<x-alert>
			<x-slot:icon>
				<x-icon.font-awesome class="fa-exclamation-circle fs-2" />
			</x-slot:icon>
			Please provide the following to continue:
			{{ !$clientUuid ? 'Client Draft, ' : '' }}
			{{ !$beneficiaryUuid ? 'Beneficiary Draft, ' : '' }}
			{{ !$relationshipId ? 'Relationship to the Beneficiary' : '' }}
		</x-alert>
	@endif
</x-card>
