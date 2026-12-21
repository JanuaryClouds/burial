<?php

namespace App\Livewire\Faq;

use App\Livewire\Forms\FaqForm;
use App\Models\Faq;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Activitylog\Models\Activity;

class Edit extends Component
{
    use WithPagination;

    private const LOG_NAME = 'faq';

    #[Locked]
    public int $faqId;

    public FaqForm $form;

    public function boot(): void
    {
        abort_unless(auth()->user()?->fresh(['roles'])?->isSystemAdministrator(), 403);
    }

    public function mount(Faq $faq): void
    {
        $this->faqId = $faq->id;
        $this->form->question = $faq->question;
        $this->form->answer = $faq->answer;
    }

    public function save(): void
    {
        $content = $this->form->validatedContent();

        $updated = DB::transaction(function () use ($content): bool {
            $faq = Faq::query()->lockForUpdate()->findOrFail($this->faqId);
            $faq->fill($content);
            $changes = $faq->getDirty();

            if ($changes === []) {
                return false;
            }

            $original = array_intersect_key($faq->getOriginal(), $changes);
            $faq->save();

            $activity = activity(self::LOG_NAME)
                ->performedOn($faq)
                ->causedBy(auth()->user())
                ->event('updated')
                ->withProperties(['old' => $original, 'attributes' => $changes])
                ->log('FAQ updated');

            if ($activity === null) {
                throw ValidationException::withMessages(['faq' => 'Edit history is unavailable. The FAQ was not updated.']);
            }

            return true;
        });

        $this->resetPage('historyPage');
        session()->flash('faq-status', $updated ? 'FAQ updated.' : 'No changes to save.');
    }

    public function delete(): void
    {
        Faq::query()->findOrFail($this->faqId)->delete();

        session()->flash('faq-status', 'FAQ deleted. You can restore it from Deleted FAQs.');
        $this->redirectRoute('system.faqs.index');
    }

    public function restore(): void
    {
        Faq::onlyTrashed()->findOrFail($this->faqId)->restore();

        session()->flash('faq-status', 'FAQ restored.');
        $this->redirectRoute('system.faqs.index');
    }

    public function render(): View
    {
        $faq = Faq::withTrashed()->findOrFail($this->faqId);
        $history = Activity::query()->inLog(self::LOG_NAME)->forSubject($faq)
            ->with('causer')->latest()->orderByDesc('id')
            ->paginate(10, pageName: 'historyPage');

        return view('livewire.faq.edit', ['faq' => $faq, 'history' => $history]);
    }
}
