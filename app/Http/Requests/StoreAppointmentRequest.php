<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validation côté serveur du formulaire de rendez-vous du site vitrine.
 * Le navigateur peut contourner les contrôles JavaScript : seules ces règles font foi.
 */
class StoreAppointmentRequest extends FormRequest
{
    /**
     * En cas d’erreur de validation, on revient toujours sur le formulaire,
     * sans dépendre de l’en-tête Referer du navigateur.
     */
    protected $redirect = '/#rendez-vous';

    /**
     * Formulaire public : tout visiteur peut déposer une demande (débit limité dans routes/web.php).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'prospect_name' => ['required', 'string', 'min:2', 'max:100'],
            'prospect_email' => ['required', 'email:rfc,filter', 'max:150'],
            // Numéro français : 0X XX XX XX XX, +33 X XX XX XX XX ou 0033…, séparateurs espace, point ou tiret.
            'prospect_phone' => ['required', 'string', 'regex:/^(?:(?:\+|00)33|0)\s?[1-9](?:[\s.-]?\d{2}){4}$/'],
            'preferred_at' => ['nullable', 'date', 'after:now'],
            'message' => ['required', 'string', 'min:10', 'max:1000'],
            // Champ piège invisible : seul un robot le remplit.
            'website' => ['prohibited'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'prospect_name.required' => 'Indiquez votre nom.',
            'prospect_name.min' => 'Votre nom doit contenir au moins 2 caractères.',
            'prospect_email.required' => 'Indiquez votre adresse e-mail.',
            'prospect_email.email' => 'Cette adresse e-mail n’est pas valide.',
            'prospect_phone.required' => 'Indiquez un numéro de téléphone.',
            'prospect_phone.regex' => 'Saisissez un numéro français valide, par exemple 06 12 34 56 78.',
            'preferred_at.date' => 'Cette date n’est pas valide.',
            'preferred_at.after' => 'Choisissez une date à venir.',
            'message.required' => 'Décrivez brièvement votre besoin.',
            'message.min' => 'Votre message doit contenir au moins 10 caractères.',
            'message.max' => 'Votre message ne doit pas dépasser 1 000 caractères.',
            'website.prohibited' => 'Demande refusée.',
        ];
    }
}
