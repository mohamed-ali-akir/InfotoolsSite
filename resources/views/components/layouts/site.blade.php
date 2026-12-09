{{-- Gabarit commun à toutes les pages du site vitrine : en-tête, navigation, pied de page. --}}
@props([
    'title' => null,
    'description' => 'InfoTools édite des logiciels de gestion (CRM, facturation, stocks, application mobile) et installe l’infrastructure qui les fait tourner. Demandez un rendez-vous avec un commercial.',
])
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#c2410c">
    <title>{{ $title ? $title.' – '.config('app.name') : config('app.name').' – Logiciels de gestion pour les entreprises' }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='22' fill='%231d4ed8'/><text x='50' y='70' font-size='60' font-family='sans-serif' font-weight='700' fill='white' text-anchor='middle'>IT</text></svg>">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-paper font-sans text-ink antialiased">

<header class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-6 py-6">
    <a href="{{ route('home') }}" class="flex items-center gap-2 font-display text-xl font-bold tracking-tight focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand">
        <span aria-hidden="true" class="grid h-8 w-8 place-items-center rounded-lg bg-brand text-sm text-paper">IT</span>
        {{ config('app.name') }}
    </a>
    <nav aria-label="Navigation principale" class="flex flex-wrap items-center gap-6 text-sm font-medium">
        <a href="{{ route('home') }}#entreprise" class="hover:text-brand focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand">L’entreprise</a>
        <a href="{{ route('home') }}#produits" class="hover:text-brand focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand">Nos produits</a>
        <a href="{{ route('home') }}#rendez-vous" class="rounded-full bg-ink px-4 py-1.5 text-paper hover:bg-brand focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand">Prendre rendez-vous</a>
    </nav>
</header>

<main {{ $attributes }}>{{ $slot }}</main>

<footer class="mx-auto flex max-w-6xl flex-wrap justify-between gap-4 px-6 py-10 text-sm text-ink/70">
    <p>© {{ date('Y') }} {{ config('app.name') }} – éditeur de logiciels de gestion.</p>
    <a href="{{ route('legal') }}" class="underline hover:text-brand">Mentions légales</a>
</footer>

</body>
</html>
