<?php

namespace App\Livewire\Faq;

use App\Livewire\Forms\FaqForm;
use App\Models\Faq;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public FaqForm $form;

    public bool $showDeleted = false;

    public function boot(): void
    {
        abort_unless(auth()->user()?->fresh(['roles'])?->isSystemAdministrator(), 403);
    }

    public function showFaqs(bool $deleted): void
    {
        $this->showDeleted = $deleted;
        $this->resetPage();
    }

    public function save(): void
    {
        Faq::create($this->form->validatedContent());

        $this->form->reset();
        $this->showFaqs(false);
        session()->flash('faq-status', 'FAQ created.');
    }

    public function render(): View
    {
        $query = Faq::query()->inDisplayOrder();

        if ($this->showDeleted) {
            $query->onlyTrashed();
        }

        return view('livewire.faq.index', ['faqs' => $query->paginate(15)]);
    }
}
