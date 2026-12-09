<x-layouts.site>
    {{-- Accueil --}}
    <section class="mx-auto grid max-w-6xl items-center gap-10 px-6 pb-20 pt-8 lg:grid-cols-2">
        <div>
            <h1 class="font-display text-5xl font-bold leading-[1.02] tracking-tight sm:text-6xl lg:text-7xl">
                Vos clients, vos factures, vos stocks. Un seul outil.
            </h1>
            <p class="mt-6 max-w-md text-lg leading-relaxed text-ink/75">
                InfoTools conçoit des logiciels de gestion pour les PME et installe l’infrastructure qui les fait tourner. Un commercial vient vous présenter la suite dans vos locaux.
            </p>
            <div class="mt-8 flex flex-wrap gap-4">
                <a href="#rendez-vous" class="rounded-full bg-brand px-6 py-3 font-semibold text-paper hover:bg-ink focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand">Demander un rendez-vous</a>
                <a href="#produits" class="rounded-full border-2 border-ink px-6 py-3 font-semibold hover:bg-ink hover:text-paper focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand">Voir les produits</a>
            </div>
        </div>

        {{-- Illustration : tableau de bord du CRM avec un graphique qui se construit --}}
        <svg viewBox="0 0 600 460" role="img" aria-label="Tableau de bord du logiciel InfoTools CRM affichant un graphique des ventes en hausse" class="w-full overflow-hidden rounded-[2rem]">
            <rect width="600" height="460" fill="#feeee2"/>
            <rect x="40" y="40" width="520" height="380" rx="18" fill="#ffffff"/>
            <rect x="40" y="40" width="520" height="44" rx="18" fill="#1f2421"/>
            <rect x="40" y="66" width="520" height="18" fill="#1f2421"/>
            @foreach ([70, 92, 114] as $x)
                <circle cx="{{ $x }}" cy="62" r="7" fill="{{ ['#f87171', '#f5c451', '#4ade80'][$loop->index] }}"/>
            @endforeach
            <rect x="64" y="110" width="140" height="64" rx="10" fill="#fbf4ee"/>
            <rect x="230" y="110" width="140" height="64" rx="10" fill="#fbf4ee"/>
            <rect x="396" y="110" width="140" height="64" rx="10" fill="#fbf4ee"/>
            <rect x="80" y="126" width="60" height="10" rx="5" fill="#a8a29e"/>
            <rect x="80" y="146" width="96" height="16" rx="6" fill="#c2410c"/>
            <rect x="246" y="126" width="60" height="10" rx="5" fill="#a8a29e"/>
            <rect x="246" y="146" width="80" height="16" rx="6" fill="#15803d"/>
            <rect x="412" y="126" width="60" height="10" rx="5" fill="#a8a29e"/>
            <rect x="412" y="146" width="104" height="16" rx="6" fill="#1f2421"/>
            <line x1="64" y1="390" x2="536" y2="390" stroke="#d6d3d1" stroke-width="2"/>
            @foreach ([90, 120, 105, 150, 140, 175, 200] as $index => $height)
                <rect class="chart-bar" style="--i: {{ $index }}" x="{{ 80 + $index * 66 }}" y="{{ 388 - $height }}" width="40" height="{{ $height }}" rx="6" fill="{{ $index === 6 ? '#c2410c' : '#f4b183' }}"/>
            @endforeach
        </svg>
    </section>

    {{-- Présentation de l’entreprise --}}
    <section id="entreprise" class="bg-ink py-20 text-paper">
        <div class="mx-auto grid max-w-6xl gap-10 px-6 lg:grid-cols-[1fr_1.4fr]">
            <h2 class="font-display text-4xl font-bold leading-tight tracking-tight">Éditeur de logiciels et intégrateur, de l’étude à la mise en service.</h2>
            <div class="max-w-xl space-y-5 text-lg leading-relaxed text-paper/80">
                <p>InfoTools développe et vend une suite de logiciels de gestion : relation client (CRM), facturation, gestion des produits et des stocks, extranet et application mobile pour les commerciaux.</p>
                <p>Nous proposons aussi le dimensionnement et la mise en place de l’infrastructure matérielle nécessaire : serveurs, réseau, sauvegardes. Un seul interlocuteur, du devis à la formation de vos équipes.</p>
            </div>
        </div>
        <dl class="mx-auto mt-14 grid max-w-6xl gap-8 px-6 sm:grid-cols-3">
            <div>
                <dt class="text-paper/70">Modules intégrés</dt>
                <dd class="font-display text-4xl font-bold">CRM · Facturation · Stocks</dd>
            </div>
            <div>
                <dt class="text-paper/70">Sur le terrain</dt>
                <dd class="font-display text-4xl font-bold">Application mobile</dd>
            </div>
            <div>
                <dt class="text-paper/70">Accompagnement</dt>
                <dd class="font-display text-4xl font-bold">Infrastructure clés en main</dd>
            </div>
        </dl>
    </section>

    {{-- Produits phares, lus dans la table products du CRM (références choisies dans config/vitrine.php) --}}
    <section id="produits" class="mx-auto max-w-6xl px-6 py-20">
        <h2 class="font-display text-4xl font-bold tracking-tight">Nos produits phares</h2>
        <p class="mt-3 max-w-lg text-ink/70">Tarifs indicatifs HT, issus du catalogue du CRM. Les conditions définitives sont fixées lors du rendez-vous.</p>

        @if ($products->isEmpty())
            <p class="mt-10 rounded-2xl border-2 border-dashed border-ink/20 p-8 text-ink/70">Le catalogue arrive bientôt. Demandez un rendez-vous pour recevoir notre documentation.</p>
        @else
            <ul class="mt-10 divide-y divide-ink/15 border-y border-ink/15">
                @foreach ($products as $product)
                    <li class="grid items-center gap-x-8 gap-y-3 py-6 sm:grid-cols-[6rem_1.2fr_2fr_auto_auto]">
                        <img src="{{ $product->imageUrl() }}" alt="" width="96" height="96" loading="lazy" class="h-24 w-24 rounded-2xl bg-brand-soft object-contain p-2">
                        <h3 class="font-display text-2xl font-bold"><a href="{{ route('products.show', $product) }}" class="hover:text-brand focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand">{{ $product->name }}</a></h3>
                        <p class="text-ink/75">{{ $product->description }}</p>
                        <span @class([
                            'w-fit rounded-full px-3 py-1 text-sm font-medium',
                            'bg-ok/15 text-ok' => $product->stock > 10,
                            'bg-warn/40 text-ink' => $product->stock > 0 && $product->stock <= 10,
                            'bg-brand-soft text-ink' => $product->stock === 0,
                        ])>{{ $product->availabilityLabel() }}</span>
                        <span class="font-display text-2xl font-bold sm:text-right">{{ $product->formattedPrice() }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    {{-- Demande de rendez-vous : enregistrée en base, puis affectée à un commercial par le responsable --}}
    <section id="rendez-vous" class="bg-brand-soft py-20">
        <div class="mx-auto grid max-w-6xl gap-12 px-6 lg:grid-cols-[1fr_1.2fr]">
            <div>
                <h2 class="font-display text-4xl font-bold leading-tight tracking-tight">Parlons de votre projet.</h2>
                <p class="mt-4 max-w-sm text-lg leading-relaxed text-ink/75">Décrivez votre besoin. Notre responsable commercial confie votre demande au commercial de votre secteur, qui vous rappelle sous 48 h.</p>
            </div>

            <div>
                @if (session('status'))
                    <p role="status" class="mb-6 rounded-2xl bg-ok px-5 py-4 font-medium text-white">{{ session('status') }}</p>
                @endif

                {{-- novalidate : le JavaScript affiche ses propres messages, le serveur reste seul juge. --}}
                <form method="POST" action="{{ route('appointments.store') }}" novalidate data-appointment-form class="space-y-5">
                    @csrf
                    {{-- Piège à robots : un humain ne voit jamais ce champ --}}
                    <div class="absolute -left-[9999px]" aria-hidden="true">
                        <label>Ne pas remplir <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    </div>

                    @php
                        $fieldClass = 'mt-1.5 block w-full rounded-xl border-2 border-ink/20 bg-white px-4 py-3 text-[#1f2421] focus:border-brand focus:outline-none focus-visible:ring-4 focus-visible:ring-brand/30';
                    @endphp

                    <div>
                        <label for="prospect_name" class="font-medium">Nom et prénom</label>
                        <input id="prospect_name" name="prospect_name" type="text" autocomplete="name" required minlength="2" maxlength="100" value="{{ old('prospect_name') }}" class="{{ $fieldClass }}" aria-describedby="err-name" @error('prospect_name') aria-invalid="true" @enderror>
                        <p id="err-name" class="mt-1.5 text-sm font-medium text-red-700" data-error-for="prospect_name">@error('prospect_name'){{ $message }}@enderror</p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="prospect_email" class="font-medium">Adresse e-mail</label>
                            <input id="prospect_email" name="prospect_email" type="email" autocomplete="email" required maxlength="150" value="{{ old('prospect_email') }}" class="{{ $fieldClass }}" aria-describedby="err-email" @error('prospect_email') aria-invalid="true" @enderror>
                            <p id="err-email" class="mt-1.5 text-sm font-medium text-red-700" data-error-for="prospect_email">@error('prospect_email'){{ $message }}@enderror</p>
                        </div>
                        <div>
                            <label for="prospect_phone" class="font-medium">Téléphone</label>
                            <input id="prospect_phone" name="prospect_phone" type="tel" autocomplete="tel" placeholder="06 12 34 56 78" required value="{{ old('prospect_phone') }}" class="{{ $fieldClass }}" aria-describedby="err-phone" @error('prospect_phone') aria-invalid="true" @enderror>
                            <p id="err-phone" class="mt-1.5 text-sm font-medium text-red-700" data-error-for="prospect_phone">@error('prospect_phone'){{ $message }}@enderror</p>
                        </div>
                    </div>

                    <div>
                        <label for="preferred_at" class="font-medium">Date souhaitée <span class="font-normal text-ink/60">(facultatif)</span></label>
                        <input id="preferred_at" name="preferred_at" type="datetime-local" value="{{ old('preferred_at') }}" class="{{ $fieldClass }}" aria-describedby="err-date" @error('preferred_at') aria-invalid="true" @enderror>
                        <p id="err-date" class="mt-1.5 text-sm font-medium text-red-700" data-error-for="preferred_at">@error('preferred_at'){{ $message }}@enderror</p>
                    </div>

                    <div>
                        <div class="flex items-baseline justify-between gap-4">
                            <label for="message" class="font-medium">Votre besoin</label>
                            <span class="text-sm text-ink/60" data-char-count aria-live="polite"></span>
                        </div>
                        <textarea id="message" name="message" rows="4" required minlength="10" maxlength="1000" class="{{ $fieldClass }}" aria-describedby="err-message" @error('message') aria-invalid="true" @enderror>{{ old('message') }}</textarea>
                        <p id="err-message" class="mt-1.5 text-sm font-medium text-red-700" data-error-for="message">@error('message'){{ $message }}@enderror</p>
                    </div>

                    <button type="submit" class="rounded-full bg-ink px-8 py-3.5 font-semibold text-paper hover:bg-brand focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ink">Envoyer ma demande</button>
                </form>
            </div>
        </div>
    </section>
</x-layouts.site>
