<div>
    @if (session('faq-status'))
        <p class="alert alert-success" role="status">{{ session('faq-status') }}</p>
    @endif

    <x-card>
        <x-slot:header><h2 class="h4 mb-0">FAQ catalog</h2></x-slot:header>

        <div class="d-flex flex-wrap gap-2 mb-4" role="group" aria-label="Filter FAQs">
            <button type="button" wire:click="showFaqs(false)" aria-pressed="{{ $showDeleted ? 'false' : 'true' }}"
                class="btn btn-sm {{ $showDeleted ? 'btn-light' : 'btn-primary' }}">Active FAQs</button>
            <button type="button" wire:click="showFaqs(true)" aria-pressed="{{ $showDeleted ? 'true' : 'false' }}"
                class="btn btn-sm {{ $showDeleted ? 'btn-primary' : 'btn-light' }}">Deleted FAQs</button>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th scope="col">Question</th>
                        <th scope="col">Answer</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($faqs as $faq)
                        <tr wire:key="faq-row-{{ $faq->id }}">
                            <td class="w-25 text-break">{{ $faq->question }}</td>
                            <td class="text-break">{{ $faq->answer }}</td>
                            <td>
                                <a href="{{ route('system.faqs.edit', $faq) }}" class="btn btn-sm btn-light-primary"
                                    aria-label="View FAQ: {{ $faq->question }}">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3">{{ $showDeleted ? 'No deleted FAQs.' : 'No FAQs yet.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $faqs->links('livewire::bootstrap') }}
    </x-card>

    <x-card>
        <x-slot:header><h2 class="h4 mb-0">New FAQ</h2></x-slot:header>

        <form wire:submit="save">
            @include('livewire.faq.fields')

            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="save">
                Add FAQ
            </button>
        </form>
    </x-card>
</div>
