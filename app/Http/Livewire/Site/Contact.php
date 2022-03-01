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
    public string $contact = '';
    public string $message = '';

    public array $rules = [
        'name' => 'required',
        'email' => 'required',
        'phone' => 'required',
        'contact' => 'sometimes',
        'message' => 'sometimes',
    ];

    public function mount(){
        $this->name = !empty(auth()->user()->nome) ? auth()->user()->nome : '';
        $this->email = !empty(auth()->user()->email) ? auth()->user()->email : '';
        $this->phone = !empty(auth()->user()->telefone) ? auth()->user()->telefone : '';
    }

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
            'contact' => $this->contact,
            'message' => $this->message,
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
        $this->contact = '';
        $this->message = '';
    }
}
