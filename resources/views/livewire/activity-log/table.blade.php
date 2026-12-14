<div wire:poll.10s="loadData">
    <x-card>
        <x-slot:header>{{ $kind === 'security' ? 'Authentication and Authorization' : 'General Activity' }}</x-slot:header>
        <x-data-table :columns="$columns" :data="$mappedLogs" :data-table-id="$this->tableId()"
            :card-fields="['primary' => 'description', 'secondary' => 'source', 'tertiary' => $kind === 'security' ? 'risk_score' : 'source', 'date' => 'logged_at']" />
    </x-card>
</div>
