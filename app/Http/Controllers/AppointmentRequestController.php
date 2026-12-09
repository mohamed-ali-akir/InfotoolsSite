<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Mail\AppointmentReceived;
use App\Models\AppointmentRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

/**
 * Réception des demandes de rendez-vous déposées sur le site vitrine.
 */
class AppointmentRequestController extends Controller
{
    /**
     * Enregistre la demande ; le responsable l’affectera ensuite à un commercial depuis le CRM.
     */
    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        // La demande et sa ligne d’audit (INSERT) sont écrites ensemble ou pas du tout.
        $appointmentRequest = DB::transaction(fn () => AppointmentRequest::create([
            ...$request->safe()->except('website'),
            'status' => AppointmentRequest::STATUS_REQUESTED,
        ]));

        // Un échec d’envoi ne doit pas faire perdre la demande déjà enregistrée.
        rescue(fn () => Mail::to($appointmentRequest->prospect_email)->send(new AppointmentReceived($appointmentRequest)));

        return redirect()
            ->to(route('home').'#rendez-vous')
            ->with('status', 'Merci ! Votre demande est bien reçue. Un e-mail de confirmation vous a été envoyé.');
    }
}
