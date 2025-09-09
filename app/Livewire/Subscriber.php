<?php

namespace App\Livewire;

use App\Models\Subscriber as ModelsSubscriber;

use Livewire\Component;

class Subscriber extends Component
{
    public $email;

    protected $rules = [
        'email' => 'required|email|unique:subscribers,email|max:255',
    ];

    public function submit()
    {
        $this->validate();

ModelsSubscriber ::create([
            'email' => $this->email,
        ]);

        session()->flash('message', 'Thank you for subscribing!');

        $this->reset('email');
    }
    public function render()
    {
        return view('livewire.subscriber');
    }
}
