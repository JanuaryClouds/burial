<x-card>
    <x-slot:header>Application Summary</x-slot:header>
    @if ($inlineApplicationDetails ?? false)
        @include('livewire.application.summary', [
            'client' => $application->client,
            'beneficiary' => $application->beneficiary,
        ])
    @else
        <livewire:application.summary :application="$application" defer />
    @endif
    <x-slot:footer class="responsive-actions">
        @if (! auth()->user()->isInternal() || auth()->user()->hasOfficeAccess())
            <a wire:navigate href="{{ route('client.show', $application->client) }}" class="btn btn-sm btn-light">
                <x-icon.font-awesome class="fa-up-right-from-square" />
                <span>Show Client</span>
            </a>
            <a wire:navigate href="{{ route('beneficiary.show', $application->beneficiary) }}" class="btn btn-sm btn-light">
                <x-icon.font-awesome class="fa-up-right-from-square" />
                <span>Show Beneficiary</span>
            </a>
            @can('changeClaimant', $application)
                <a href="{{ route('application.change-claimant', $application) }}" class="btn btn-sm btn-warning">
                    <x-icon.font-awesome class="fa-user-pen" />
                    <span>Change Claimant</span>
                </a>
            @endcan
            <x-modal wire:ignore.self wire:key="tracker-slip-{{ $application->uuid }}"
                :modalId="'tracker-slip-modal'" :modalTitle="'Tracker Slip'" :modalSize="'md'" :buttonClass="'btn-sm btn-primary'">
                <x-slot:triggerButton>
                    <x-icon.font-awesome class="fa-qrcode" />
                    <span>Show Tracker Slip</span>
                </x-slot:triggerButton>
                @include('application.partials.codes', [
                    'qrCode' => $qrCode,
                    'barcode' => $barcode,
                ])
                <x-slot:footer>
                    <a href="{{ route('application.tracker-slip', $application) }}" target="_blank"
                        class="btn btn-sm btn-primary">
                        <x-icon.font-awesome class="fa-print" />
                        <span>Print</span>
                    </a>
                </x-slot:footer>
            </x-modal>
        @endif
    </x-slot:footer>
</x-card>
