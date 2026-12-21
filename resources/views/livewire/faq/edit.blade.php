<div>
    @if (session('faq-status'))
        <p class="alert alert-success" role="status">{{ session('faq-status') }}</p>
    @endif

    <x-card>
        <x-slot:header><h2 class="h4 mb-0">{{ $faq->trashed() ? 'Deleted FAQ' : 'Edit FAQ' }}</h2></x-slot:header>

        @if ($faq->trashed())
            <p class="fw-semibold text-break">{{ $faq->question }}</p>
            <p class="text-break">{{ $faq->answer }}</p>
            <button type="button" wire:click="restore" wire:loading.attr="disabled" wire:target="restore"
                class="btn btn-primary">Restore FAQ</button>
        @else
            <form wire:submit="save">
                @include('livewire.faq.fields')

                @error('faq')
                    <p class="text-danger" role="alert">{{ $message }}</p>
                @enderror

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">Save changes</button>
                    <button type="button" class="btn btn-light-danger" wire:click="delete" wire:loading.attr="disabled"
                        wire:confirm="Hide this FAQ from the landing page and Help? You can restore it later.">Delete FAQ</button>
                </div>
            </form>
        @endif

        <x-slot:footer>
            <a class="btn btn-sm btn-light" href="{{ route('system.faqs.index') }}">Back to FAQs</a>
        </x-slot:footer>
    </x-card>

    <x-card>
        <x-slot:header><h2 class="h4 mb-0">Edit history</h2></x-slot:header>

        @forelse ($history as $entry)
            <div class="border-bottom py-3">
                <p class="fw-semibold mb-2">
                    {{ $entry->causer?->fullname() ?? ($entry->causer_id ? 'Account #'.$entry->causer_id : 'Unknown account') }}
                    &middot; {{ $entry->created_at->format('M j, Y g:i A') }}
                </p>
                @foreach ($entry->properties->get('attributes', []) as $field => $value)
                    <p class="mb-1 fw-semibold">{{ ucfirst($field) }}</p>
                    <p class="mb-1 text-break"><strong>Before:</strong> {{ $entry->properties->get('old', [])[$field] ?? '' }}</p>
                    <p class="text-break"><strong>After:</strong> {{ $value }}</p>
                @endforeach
            </div>
        @empty
            <p class="mb-0">No edits recorded yet.</p>
        @endforelse

        {{ $history->links('livewire::bootstrap') }}
    </x-card>
</div>
