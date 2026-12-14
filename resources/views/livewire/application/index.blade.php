<div class="d-flex flex-column gap-6"
	wire:poll.10s="loadData">
	{{-- start::Statistics --}}
	<div>
		@include('application.index.partials.statistics')
	</div>
	{{-- end::Statistics --}}

	{{-- start::Index --}}
	<div>
		<x-card>
			<x-data-table :navigate="true" :columns="$columns" :data="$mappedApplications" :data-table-id="$dataTableId"
                :card-fields="['primary' => 'tracking_no', 'secondary' => 'client', 'tertiary' => 'beneficiary', 'badge' => 'status', 'date' => 'application_date']" />
			<x-slot:footer class="responsive-actions">
				@can('office-access')
                    @can('view-reports')
					<a href="{{ route('report.index') }}"
						class="btn btn-primary">
						<x-icon.font-awesome class="fa-chart-bar" />
						<span>Generate Report</span>
					</a>
                    @endcan
					<a wire:navigate href="{{ route('application.search') }}"
						class="btn btn-primary">
						<x-icon.font-awesome class="fa-qrcode" />
						<span>Scan Barcode</span>
					</a>
				@endcan

                @can('walk-in-intake')
                    <a href="{{ route('walk-in.index') }}" class="btn btn-primary">
                        <x-icon.font-awesome class="fa-person-walking" />
                        <span>Walk-in Intake</span>
                    </a>
                @endcan
                @include('components.record-export-trigger')
				@if (! auth()->user()->isInternal())
					<a wire:navigate href="{{ route('application.create') }}"
						class="btn btn-primary">
						<x-icon.font-awesome class="fa-plus" />
						<span>New Application</span>
					</a>
				@endif
			</x-slot:footer>
		</x-card>
	</div>
	{{-- end::Index --}}

	@can('office-access')
		{{-- start::Charts --}}
		<div>
			@include('application.index.partials.charts')
		</div>
		{{-- end::Charts --}}
	@endcan
</div>
