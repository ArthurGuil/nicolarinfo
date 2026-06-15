<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Models\Contact;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    /**
     * Enregistre un nouveau contact (formulaire public).
     */
    public function store(StoreContactRequest $request): JsonResponse
    {
        $contact = Contact::create($request->validated());

        return response()->json([
            'message' => 'Contact enregistré avec succès.',
            'contact' => $contact,
        ], 201);
    }

    /**
     * Retourne un contact par son ID (pour pré-remplir le formulaire de modification).
     */
    public function show(Contact $contact): JsonResponse
    {
        return response()->json($contact);
    }

    /**
     * Met à jour un contact existant (formulaire de modification public).
     */
    public function update(UpdateContactRequest $request, Contact $contact): JsonResponse
    {
        $contact->update($request->validated());

        return response()->json([
            'message' => 'Contact mis à jour avec succès.',
            'contact' => $contact->fresh(),
        ]);
    }
}
