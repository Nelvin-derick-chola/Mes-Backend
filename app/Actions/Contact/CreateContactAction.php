<?php

namespace App\Actions\Contact;

use App\Models\Contact;

class CreateContactAction
{
    public function execute(array $data, array $meta = []): Contact
    {
        return Contact::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'subject' => $data['subject'],
            'message' => $data['message'],
            'status' => 'new',
            'ip_address' => $meta['ip_address'] ?? null,
            'user_agent' => $meta['user_agent'] ?? null,
        ]);
    }
}