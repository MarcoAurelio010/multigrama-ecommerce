<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SiteContact extends Mailable
{
    use Queueable, SerializesModels;

    public $name;
    public $phone;
    public $segment;
    public $email;
    public $contact;
    public $needs;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(array $data)
    {
        $this->name = array_key_exists('name', $data) ? $data['name'] : '';
        $this->phone = array_key_exists('phone', $data) ? $data['phone'] : '';
        $this->segment = array_key_exists('segment', $data) ? $data['segment'] : '';
        $this->email = array_key_exists('email', $data) ? $data['email'] : '';
        $this->contact = array_key_exists('contact', $data) ? $data['contact'] : '';
        $this->needs = array_key_exists('needs', $data) ? $data['needs'] : '';
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.contato-site');
    }
}
