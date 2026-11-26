<?php

namespace App\Actions\Contact;

use App\Mail\ContactFormMail;
use App\Models\Contact;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendContactNotificationAction
{
    //Execute the action to send the contact notification email.
    public function execute(Contact $contact): void
    {
        //Get admin email from settings (fallback to config)
        $adminEmail = Setting::get('contact_email')
            ?? config('mail.from.address')
            ?? 'admin@mercury.co.zm';

        try {
            Mail::to($adminEmail)->queue(new ContactFormMail($contact));

            Log::info('Contact notification queued', [
                'contact_id' => $contact->id,
                'admin_email' => $adminEmail,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to queue contact notification', [
                'contact_id' => $contact->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}