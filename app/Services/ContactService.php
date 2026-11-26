<?php

namespace App\Services;

use App\Models\Contact;
use App\Actions\Contact\CreateContactAction;
use App\Actions\Contact\SendContactNotificationAction;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ContactService
{
    public function __construct(
        private CreateContactAction $createAction,
        private SendContactNotificationAction $sendNotificationAction
    ) {}

    // ──────────────────────────────────────────────────────────────
    // READ METHODS
    // ──────────────────────────────────────────────────────────────

    //Get paginated contact submissions with filters.
    public function getPaginated(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = Contact::query();

        if (isset($filters['status']) && $filters['status']) {
            $query->status($filters['status']);
        }

        if (isset($filters['search']) && $filters['search']) {
            $query->search($filters['search']);
        }

        if (isset($filters['from']) && isset($filters['to'])) {
            $query->betweenDates($filters['from'], $filters['to']);
        }

        return $query->recent()->paginate($perPage);
    }

    //Find a contact by ID.
    public function findById(int $id): Contact
    {
        return Contact::findOrFail($id);
    }

    // ──────────────────────────────────────────────────────────────
    // WRITE METHODS
    // ──────────────────────────────────────────────────────────────

    //Submit a new contact form (public).
    public function submit(array $data, array $meta = []): Contact
    {
        $contact = DB::transaction(function () use ($data, $meta) {
            return $this->createAction->execute($data, $meta);
        });

        //Queue email notification to admin
        $this->sendNotificationAction->execute($contact);

        Log::info('Contact form submitted', [
            'contact_id' => $contact->id,
            'email' => $contact->email,
            'ip_address' => $meta['ip_address'] ?? null,
        ]);

        return $contact;
    }

    //Mark a contact as read.
    public function markAsRead(Contact $contact): Contact
    {
        $contact->markAsRead();
        return $contact->refresh();
    }

    //Mark a contact as replied.
    public function markAsReplied(Contact $contact): Contact
    {
        $contact->markAsReplied();
        return $contact->refresh();
    }

    // Archive a contact.
    public function archive(Contact $contact): Contact
    {
        $contact->archive();
        return $contact->refresh();
    }

    //Add an internal note.
    public function addNote(Contact $contact, string $note): Contact
    {
        $contact->addNote($note);
        return $contact->refresh();
    }

    //Delete a contact (soft delete).
    public function delete(Contact $contact): bool
    {
        $result = $contact->delete();

        if ($result) {
            Log::info('Contact deleted', [
                'contact_id' => $contact->id,
                'email' => $contact->email,
                'user_id' => auth()->id(),
            ]);
        }

        return $result;
    }
}