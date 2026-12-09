<?php

namespace App\Mail;

use App\Models\AppointmentRequest;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class AppointmentReceived extends Mailable
{
    public function __construct(public AppointmentRequest $appointment) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Votre demande de rendez-vous est bien reçue');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.appointment-received');
    }
}
