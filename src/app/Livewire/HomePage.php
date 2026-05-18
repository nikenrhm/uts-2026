<?php

namespace App\Livewire;

use App\Models\Contact;
use Livewire\Component;

class HomePage extends Component
{
    public $name;

    public $email;

    public $subject;

    public $message;

    public function saveContact()
    {
        $this->validate([

            'name' => 'required',
            'email' => 'required|email',
            'subject' => 'required',
            'message' => 'required',

        ]);

        Contact::create([

            'name' => $this->name,
            'email' => $this->email,
            'subject' => $this->subject,
            'message' => $this->message,

        ]);

        $this->reset();

        session()->flash('success', 'Message sent successfully!');
    }

    public function render()
    {
        return view('livewire.home-page')
            ->layout('layouts.app');
    }
}