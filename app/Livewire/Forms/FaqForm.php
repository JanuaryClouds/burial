<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;

class FaqForm extends Form
{
    #[Validate('required|string|max:500', onUpdate: false)]
    public string $question = '';

    #[Validate('required|string|max:10000', onUpdate: false)]
    public string $answer = '';

    /** @return array{question: string, answer: string} */
    public function validatedContent(): array
    {
        $this->question = trim($this->question);
        $this->answer = trim($this->answer);
        $this->validate();

        return ['question' => $this->question, 'answer' => $this->answer];
    }
}
