<?php

namespace App\Http\Livewire\Site;

use Livewire\Component;
use Mail;

class Contact extends Component
{
    public $name;
    public $email;
    public $phone;
    public $contact;
    public $userMessage;

    protected $rules = [
        'name' => 'required',
        'email' => 'required|email',
        'phone' => 'required|min:5',
        'contact' => 'sometimes',
        'userMessage' => 'sometimes',
    ];

    public function render()
    {
        return view('livewire.site.contact');
    }

    public function contactFormSubmit()
    {
        Mail::send(
            'emails.contato-site',
            array(
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'contact' => $this->contact,
                'userMessage' => $this->userMessage,
            ),
            function ($message) {
                $message->from(env('MAIL_FROM_ADDRESS'));
                $message->to(env('MAIL_TO_ADMIN'))->subject(env('MAIL_FROM_NAME'));
            }
        );

        $this->dispatchBrowserEvent('showModal');
        $this->clearFields();
    }

    private function clearFields()
    {
        $this->name = '';
        $this->email = '';
        $this->phone = '';
        $this->contact = '';
        $this->userMessage = '';
    }
}
