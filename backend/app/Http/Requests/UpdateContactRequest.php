<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom'         => ['sometimes', 'required', 'string', 'max:100'],
            'prenom'      => ['sometimes', 'required', 'string', 'max:100'],
            'email'       => ['sometimes', 'required', 'email:rfc,dns', 'max:255'],
            'telephone'   => ['sometimes', 'required', 'regex:/^0[1-9][0-9]{8}$/'],
            'adresse'     => ['sometimes', 'required', 'string', 'max:255'],
            'code_postal' => ['sometimes', 'required', 'regex:/^[0-9]{5}$/'],
            'ville'       => ['sometimes', 'required', 'string', 'max:100'],
            'commentaire' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required'         => 'Le nom est obligatoire.',
            'nom.max'              => 'Le nom ne peut pas dépasser 100 caractères.',
            'prenom.required'      => 'Le prénom est obligatoire.',
            'prenom.max'           => 'Le prénom ne peut pas dépasser 100 caractères.',
            'email.required'       => "L'adresse email est obligatoire.",
            'email.email'          => "L'adresse email n'est pas valide.",
            'telephone.required'   => 'Le numéro de téléphone est obligatoire.',
            'telephone.regex'      => 'Le numéro doit comporter exactement 10 chiffres et commencer par 0 (ex: 0612345678).',
            'adresse.required'     => "L'adresse est obligatoire.",
            'code_postal.required' => 'Le code postal est obligatoire.',
            'code_postal.regex'    => 'Le code postal doit comporter exactement 5 chiffres.',
            'ville.required'       => 'La ville est obligatoire.',
            'commentaire.max'      => 'Le commentaire ne peut pas dépasser 2000 caractères.',
        ];
    }
}
