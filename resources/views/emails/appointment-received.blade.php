{{-- E-mail de confirmation envoyé au prospect après sa demande de rendez-vous. --}}
<p>Bonjour {{ $appointment->prospect_name }},</p>
<p>Nous avons bien reçu votre demande de rendez-vous. Notre responsable commercial la confie au commercial de votre secteur, qui vous rappelle sous 48 h au {{ $appointment->prospect_phone }}.</p>
@if ($appointment->preferred_at)
    <p>Date souhaitée : {{ $appointment->preferred_at->translatedFormat('l j F Y à H\hi') }}.</p>
@endif
<p>À bientôt,<br>L’équipe {{ config('app.name') }}</p>
