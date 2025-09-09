<?php

namespace App\Livewire;

use App\Models\JoinUs as ModelsJoinUs;
use Livewire\Component;

class JoinUs extends Component
{
    public $name = '';
    public $graduationYear = '';
    public $major = '';
    public $email = '';
    public $linkedin = '';
    public $currentLocation = '';
    public $interests = [];

    protected $rules = [
        'name' => 'required|string|max:255',
        'graduationYear' => 'required|integer|min:2000|max:2030',
        'major' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'linkedin' => 'nullable|url|max:255',
        'currentLocation' => 'required|string|max:255',
        'interests' => 'nullable|array',
        'interests.*' => 'string|max:255',
    ];

    public function submit()
    {
        $this->validate();
      ModelsJoinUs::create([
    'name' => $this->name,
    'graduation_year' => $this->graduationYear,
    'major' => $this->major,
    'email' => $this->email,
    'linkedin' => $this->linkedin,
    'current_location' => $this->currentLocation,
    'interests' => json_encode($this->interests), 
]);


      
        session()->flash('success', 'You have successfully joined our community!');

        $this->reset();
    }

    public function render()
    {
        return view('livewire.join-us');
    }
}
