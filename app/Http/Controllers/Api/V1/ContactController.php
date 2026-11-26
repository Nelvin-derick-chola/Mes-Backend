<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Contact\StoreContactRequest;
use App\Http\Resources\ContactResource;
use App\Services\ContactService;
use App\Models\Contact;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private ContactService $contactService
    ) {}

    // ──────────────────────────────────────────────────────────────
    // PUBLIC METHODS (No authentication required)
    // ──────────────────────────────────────────────────────────────

    /**
     * Submit a contact form message (public endpoint).
     */
    public function send(StoreContactRequest $request): JsonResponse
    {
        $contact = $this->contactService->submit(
            $request->validated(),
            [
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]
        );

        return $this->success(
            new ContactResource($contact),
            'Your message has been sent. We will get back to you shortly.',
            201
        );
    }

    // ──────────────────────────────────────────────────────────────
    // ADMIN METHODS (Authentication + Authorization required)
    // ──────────────────────────────────────────────────────────────

    /**
     * Get all contact submissions (admin endpoint).
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Contact::class);

        $filters = $request->only(['status', 'search', 'from', 'to']);
        $perPage = min($request->get('per_page', 20), 100);

        $contacts = $this->contactService->getPaginated($filters, $perPage);

        return $this->success(
            ContactResource::collection($contacts),
            'Contact submissions retrieved successfully'
        );
    }

    /**
     * Get a single contact submission (admin endpoint).
     */
    public function show(Contact $contact): JsonResponse
    {
        $this->authorize('view', $contact);

        // 🔥 Auto-mark as read when viewing
        if (!$contact->isRead()) {
            $this->contactService->markAsRead($contact);
            $contact->refresh();
        }

        return $this->success(
            new ContactResource($contact),
            'Contact submission retrieved successfully'
        );
    }

    /**
     * Mark a contact as read (admin endpoint).
     */
    public function markAsRead(Contact $contact): JsonResponse
    {
        $this->authorize('update', $contact);

        $updated = $this->contactService->markAsRead($contact);

        return $this->success(
            new ContactResource($updated),
            'Contact marked as read'
        );
    }

    /**
     * Mark a contact as replied (admin endpoint).
     */
    public function markAsReplied(Contact $contact): JsonResponse
    {
        $this->authorize('update', $contact);

        $updated = $this->contactService->markAsReplied($contact);

        return $this->success(
            new ContactResource($updated),
            'Contact marked as replied'
        );
    }

    /**
     * Archive a contact (admin endpoint).
     */
    public function archive(Contact $contact): JsonResponse
    {
        $this->authorize('update', $contact);

        $updated = $this->contactService->archive($contact);

        return $this->success(
            new ContactResource($updated),
            'Contact archived'
        );
    }

    /**
     * Add an internal note to a contact (admin endpoint).
     */
    public function addNote(Request $request, Contact $contact): JsonResponse
    {
        $this->authorize('update', $contact);

        $request->validate([
            'note' => 'required|string|max:1000',
        ]);

        $updated = $this->contactService->addNote($contact, $request->input('note'));

        return $this->success(
            new ContactResource($updated),
            'Note added successfully'
        );
    }

    /**
     * Delete a contact submission (admin endpoint).
     */
    public function destroy(Contact $contact): JsonResponse
    {
        $this->authorize('delete', $contact);

        $this->contactService->delete($contact);

        return $this->success(null, 'Contact submission deleted successfully');
    }
}