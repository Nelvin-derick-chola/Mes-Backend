<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactFormMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    // This receives the data from the controller
    public function __construct($data)
    {
        $this->data = $data;
    }

    // This builds the email
    public function build()
    {
        return $this->from(config('mail.from.address'), config('mail.from.name'))
                    ->subject('New Contact Inquiry: ' . $this->data['subject'])
                    ->view('emails.contact-form') 
                    ->with('data', $this->data);
    }
}