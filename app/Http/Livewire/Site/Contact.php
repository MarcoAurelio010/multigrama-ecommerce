<?php

namespace App\Http\Livewire\Site;

use Livewire\Component;
use App\Mail\SiteContact;
use Illuminate\Support\Facades\Mail;

class Contact extends Component
{
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $segment = '';
    public string $needs = '';
    public string $contact = '';

    public array $rules = [
        'name' => 'required',
        'email' => 'required',
        'phone' => 'required',
        'segment' => 'required|min:1',
        'needs' => 'sometimes',
        'contact' => 'sometimes',
    ];

    public function render()
    {
        return view('livewire.site.contact');
    }

    public function updated(string $field)
    {
        $this->validateOnly($field);
    }

    public function send()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'segment' => $this->segment,
            'needs' => $this->needs,
            'contact' => $this->contact,
        ];

        dispatch(
            fn ()  => 
            Mail::to(
                env(
                    'MAIL_ADMIN_ADDRESS',
                    env('MAIL_FROM_ADDRESS')
                ))->send(new SiteContact($data)
        ))->afterResponse();
        
        $this->clear();
        $this->dispatchBrowserEvent('showModal');
    }

    public function clear()
    {
        $this->name = '';
        $this->email = '';
        $this->phone = '';
        $this->segment = '';
        $this->needs = '';
        $this->contact = '';
    }
}
