<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Registration;

class RegistrationForm extends Component
{
    
    use WithFileUploads;

    public $membershipType;
    public $fullname, $fullname_private = false;
    public $dateOfBirth, $dateOfBirth_private = false;
    public $graduatedFrom, $graduatedFrom_private = false;
    public $durationOfStudy, $durationOfStudy_private = false;
    public $fieldOfStudy, $fieldOfStudy_private = false;
    public $degreeObtained, $degreeObtained_private = false;
    public $scholarship, $scholarship_private = false;
    public $address, $address_private = false;
    public $email, $email_private = false;
    public $phone, $phone_private = false;
    public $occupation, $occupation_private = false;
    public $organization, $organization_private = false;
    public $image, $image_private = false;
    public $document, $document_private = false;
    public $agreeTerms = false;

    protected $rules = [
        'membershipType' => 'required',
        'fullname' => 'required|string|max:255',
        'dateOfBirth' => 'nullable|date',
        'graduatedFrom' => 'nullable|string|max:255',
        'durationOfStudy' => 'nullable|string|max:255',
        'fieldOfStudy' => 'nullable|string|max:255',
        'degreeObtained' => 'nullable|string|max:255',
        'scholarship' => 'nullable|string',
        'address' => 'nullable|string|max:255',
        'email' => 'nullable|email|unique:registrations,email',
        'phone' => 'nullable|string|max:20',
        'image' => 'nullable|image|max:2048',
        'document' => 'nullable|mimes:pdf,doc,docx,png,jpg,jpeg|max:4096',
        'agreeTerms' => 'accepted',
    ];

    public function submit()
    {
        // dd($this);
        $this->validate();

        $imagePath = $this->image ? $this->image->store('registrations/images', 'public') : null;
        $documentPath = $this->document ? $this->document->store('registrations/documents', 'public') : null;

        Registration::create([
            'membership_type' => $this->membershipType,
            'fullname' => $this->fullname,
            'fullname_private' => $this->fullname_private,
            'date_of_birth' => $this->dateOfBirth,
            'date_of_birth_private' => $this->dateOfBirth_private,
            'graduated_from' => $this->graduatedFrom,
            'graduated_from_private' => $this->graduatedFrom_private,
            'duration_of_study' => $this->durationOfStudy,
            'duration_of_study_private' => $this->durationOfStudy_private,
            'field_of_study' => $this->fieldOfStudy,
            'field_of_study_private' => $this->fieldOfStudy_private,
            'degree_obtained' => $this->degreeObtained,
            'degree_obtained_private' => $this->degreeObtained_private,
            'scholarship' => $this->scholarship,
            'scholarship_private' => $this->scholarship_private,
            'address' => $this->address,
            'address_private' => $this->address_private,
            'email' => $this->email,
            'email_private' => $this->email_private,
            'phone' => $this->phone,
            'phone_private' => $this->phone_private,
            'occupation' => $this->occupation,
            'occupation_private' => $this->occupation_private,
            'organization' => $this->organization,
            'organization_private' => $this->organization_private,
            'image' => $imagePath,
            'image_private' => $this->image_private,
            'document' => $documentPath,
            'document_private' => $this->document_private,
        ]);

        session()->flash('success', 'Registration submitted successfully!');

        $this->reset(); // clear the form
    }

    public function render()
    {
        return view('livewire.registration-form');
    }
}

