{{-- Fiche détaillée d’un produit du catalogue (table products du CRM, retrouvé par sa référence sku). --}}
<x-layouts.site :title="$product->name" :description="$product->description" class="mx-auto max-w-3xl px-6 py-12">
    <a href="{{ route('home') }}#produits" class="text-sm font-medium underline hover:text-brand">Retour aux produits</a>

    <img src="{{ $product->imageUrl() }}" alt="" width="320" height="320" class="mt-8 h-64 w-64 rounded-3xl bg-brand-soft object-contain p-6">

    <h1 class="mt-8 font-display text-5xl font-bold leading-tight tracking-tight">{{ $product->name }}</h1>
    <p class="mt-6 max-w-xl text-xl leading-relaxed text-ink/80">{{ $product->description }}</p>

    <dl class="mt-10 grid max-w-sm grid-cols-2 gap-y-4 border-y border-ink/15 py-6">
        <dt class="text-ink/70">Tarif indicatif HT</dt>
        <dd class="text-right font-display text-2xl font-bold">{{ $product->formattedPrice() }}</dd>
        <dt class="text-ink/70">Disponibilité</dt>
        <dd class="text-right font-medium">{{ $product->availabilityLabel() }}</dd>
    </dl>

    <a href="{{ route('home') }}#rendez-vous" class="mt-10 inline-block rounded-full bg-brand px-6 py-3 font-semibold text-paper hover:bg-ink focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand">Demander un rendez-vous</a>
</x-layouts.site>
