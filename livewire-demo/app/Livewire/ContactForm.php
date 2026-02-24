<?php

namespace App\Livewire;

use Livewire\Component;

class ContactForm extends Component
{
    public $name = '';

    public $message = '';

    public function mount(): void
    {
        $this->name = 'Guest';
    }

    public function submit(): void
    {
        $this->validate([
            'name' => 'required|min:3',
            'message' => 'required|min:5',
        ]);

        session()->flash('success', 'Message sent successfully!');
        $this->reset(['name', 'message']);
        $this->dispatch('messageSent');
    }

    public function getMessageLengthProperty(): int
    {
        return strlen($this->message);
    }

    public function updated($property): void
    {
        // Runs whenever any property changes (e.g. for logging or side effects)
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
