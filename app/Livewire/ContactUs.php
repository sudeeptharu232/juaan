<?php

namespace App\Livewire;

use App\Models\ContactUs as ModelsContactUs;
use Livewire\Component;

class ContactUs extends Component
{

    public $name;
    public $email;
    public $subject;
    public $phone;
    public $message;


    public function saveContact()
    {
        // dd($this);
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:1000',
        ]);


        ModelsContactUs::create([
            'name' => $this->name,
            'email' => $this->email,
            'message' => $this->message,
        ]);

        session()->flash('message', 'Thank you for contacting us! We will get back to you soon.');

        $this->reset(['name', 'email', 'message']);
    }

    public function render()
    {
        return view('livewire.contact-us');
    }
}
