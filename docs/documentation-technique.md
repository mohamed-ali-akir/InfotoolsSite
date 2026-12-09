# Documentation technique – Site vitrine InfoTools

## 1. Rôle dans le projet

Le site vitrine est la façade publique d’InfoTools (mission 3 SLAM). Il utilise **la base commune**, dont le schéma est défini par les migrations du CRM web (dépôt `mohamed-ali-akir/infotools`, voir son `docs/SCHEMA-COMMUN.md`). Tant que le serveur de bases de données (partie SISR) n’est pas installé, cette base est le **fichier SQLite du CRM** (`database/database.sqlite`), auquel le site se branche par `DB_DATABASE` (chemin absolu). Le jour où le serveur MySQL existe, il suffit de changer le bloc `DB_*` du `.env` : le code est le même et il est testé sur les deux moteurs.

De même, le CRM simule l’annuaire Active Directory (comptes de démonstration) tant que le vrai n’est pas installé. Le site n’a pas de connexion : il n’utilise pas l’annuaire, seulement les comptes déjà enregistrés dans `users`.

```
Visiteur ──► Site vitrine (Laravel) ──► base commune ◄── CRM web Laravel / CRM C# (vues)
                 │ SELECT products                       │ gère products, clients, appointments
                 │ INSERT appointment_requests           │ le responsable affecte les demandes
                 └ INSERT audit_logs                     └ écrit aussi dans audit_logs (même format)
```

Hébergement prévu : serveur web de la DMZ (partie SISR) ; la base est sur le serveur de bases de données du LAN.

## 2. Architecture (MVC Laravel)

| Couche | Fichier | Rôle |
|---|---|---|
| Routes | `routes/web.php` | `GET /`, `GET /produits/{sku}`, `GET /mentions-legales`, `POST /rendez-vous` (limité à 5 envois par minute et par adresse IP) |
| Configuration | `config/vitrine.php` | Références des produits phares (`VITRINE_FEATURED_SKUS`) |
| Contrôleurs | `HomeController` | Charge les produits phares, dans l’ordre de la configuration |
| | `ProductController` | Fiche d’un produit, retrouvé par sa référence `sku` (404 si inconnue) |
| | `AppointmentRequestController` | Valide, enregistre la demande dans une transaction, envoie l’e-mail de confirmation |
| Validation | `StoreAppointmentRequest` | Règles serveur et messages d’erreur en français |
| Modèles | `Product`, `AppointmentRequest`, `AuditLog`, `User` | Accès aux tables, logique d’affichage (prix, disponibilité) |
| Observer | `AppointmentRequestObserver` | Écrit le journal d’audit à chaque création, modification ou suppression d’une demande |
| Vues | `resources/views/` | Gabarit commun `components/layouts/site.blade.php`, accueil, fiche produit, mentions légales, e-mail |
| Front | `resources/css/app.css`, `resources/js/app.js` | Charte graphique Tailwind ; aide à la saisie du formulaire |

### Charte graphique

Les couleurs sont définies une seule fois, dans `resources/css/app.css` (bloc `@theme`), et utilisées par les classes Tailwind (`bg-brand`, `text-ink`…). Orange terracotta et anthracite sur blanc chaud : ni bleu ni violet, pour se distinguer des autres groupes. Un thème sombre suit automatiquement le réglage du système.

| Rôle | Nom | Clair | Sombre |
|---|---|---|---|
| Couleur principale (boutons, liens, graphique) | `brand` | `#c2410c` | `#fb923c` |
| Fond léger (formulaire, vignettes) | `brand-soft` | `#feeee2` | `#3b2417` |
| Texte et bandeaux | `ink` | `#1f2421` | `#f5f2ed` |
| Fond de page | `paper` | `#faf8f5` | `#1c1917` |
| Disponible | `ok` | `#15803d` | `#4ade80` |

Contrastes (WCAG AA, 4,5:1 minimum pour le texte) : `brand` sur `paper` 4,9:1 ; `ink` sur `paper` 14,9:1. Polices hébergées avec le site : Bricolage Grotesque (titres) et Instrument Sans (texte).

## 3. Base de données

### Tables du CRM utilisées par le site

Le site ne crée pas ces tables. Les migrations `2026_10_14_000001_add_username_to_users_table` et `2026_10_14_000002_create_crm_tables` sont des **copies conformes** de celles du CRM, avec les mêmes noms de fichiers :
- sur la base commune, elles sont déjà enregistrées dans la table `migrations`, donc Laravel ne les rejoue pas ;
- sur une base autonome (essais, tests), elles recréent le même schéma.

Si le schéma du CRM évolue, il faut recopier ces fichiers.

**products** (lecture seule pour le site)

| Colonne | Type | Usage par le site |
|---|---|---|
| name, description | varchar, text | affichés |
| sku | varchar unique | référence : adresse de la fiche (`/produits/IT-CRM-PRO`) et choix des produits phares |
| price | decimal(10,2) | prix HT en euros, affiché « 390,00 € » |
| stock | int non signé | « Sur commande » à 0, « Stock limité » jusqu’à 10, « Disponible » au-delà |

**users** : comptes internes, avec `role` (`responsable` ou `commercial`) et `username` (identifiant AD), ajoutés par la migration du CRM.

**audit_logs** : journal commun aux quatre applications.

| Colonne | Contenu |
|---|---|
| user_id | auteur de l’action (null pour un visiteur du site) |
| table_name, row_id | ligne concernée |
| action | `INSERT`, `UPDATE` ou `DELETE` (le CRM ajoute `LOGIN`, `ACCESS_DENIED`…) |
| changed | JSON `{"before": …, "after": …}` ; pour un UPDATE, seuls les champs modifiés |
| ip | adresse du visiteur |
| created_at | horodatage |

### Table propre au site : appointment_requests

Créée par `2026_12_09_000001_create_appointment_requests_table`, comme le recommande `SCHEMA-COMMUN.md`. La table `appointments` du CRM exige un client et un commercial, que le visiteur n’a pas encore.

| Colonne | Type | Remarque |
|---|---|---|
| prospect_name, prospect_email, prospect_phone, message | | saisis par le visiteur |
| preferred_at | datetime, nullable | date souhaitée |
| status | varchar(20) indexé | `requested` → `assigned` → `done` |
| assigned_user_id | FK users, nullable | commercial choisi par le responsable |
| appointment_id | FK appointments, nullable | RDV créé dans le CRM à partir de la demande |

Avec SQLite, les deux applications partagent un fichier : le site attend jusqu’à 5 s (`busy_timeout`) si le CRM est en train d’écrire. Quand le CRM relance `migrate:fresh --seed`, la table `appointment_requests` est supprimée : relancer alors `php artisan migrate` côté site.

Droits MySQL conseillés pour le compte du site (base sur serveur) : `SELECT` sur `products` et `users`, `INSERT` sur `appointment_requests` et `audit_logs`.

## 4. Journal d’audit

L’observer `AppointmentRequestObserver` est attaché au modèle `AppointmentRequest` (`#[ObservedBy]`). Toute écriture faite par Eloquent est tracée, au format du CRM :

- dépôt d’une demande sur le site → `INSERT`, `user_id` null, adresse IP du visiteur ;
- affectation par le responsable → `UPDATE` avec l’état avant et après ;
- suppression → `DELETE` avec l’état avant.

Les requêtes d’analyse (`docs/requetes-analyse-audit.sql`) portent sur le journal commun. Elles couvrent à la fois les RDV du CRM (`appointments`) et les demandes du site (`appointment_requests`).

## 5. Sécurité

| Mesure | Mise en œuvre |
|---|---|
| Validation serveur | `StoreAppointmentRequest` : e-mail `email:rfc,filter` (refuse `nom@localhost`), téléphone français par expression régulière, message de 10 à 1 000 caractères, date future |
| Injection SQL | Requêtes paramétrées d’Eloquent ; la validation refuse en plus les caractères hors format |
| XSS | Échappement systématique par Blade (`{{ }}`) |
| CSRF | Jeton `@csrf` dans le formulaire, contrôlé par Laravel (HTTP 419 sinon) |
| Affectation de masse | Seuls les champs validés sont enregistrés ; `status` et `assigned_user_id` sont imposés par le contrôleur |
| Spam | Champ piège `website` invisible, limite de 5 envois par minute (HTTP 429) |
| Intégrité | Demande et ligne d’audit écrites dans une même transaction |
| Moindre privilège | Sur serveur MySQL : compte du site limité à la lecture du catalogue et à l’insertion des demandes et du journal (en SQLite, droits du fichier au niveau du système) |
| Configuration | `.env` exclu du dépôt ; en production `APP_DEBUG=false` |

## 6. Déploiement sur le serveur web de la DMZ

1. Installer PHP 8.4 (extensions `pdo_sqlite` ou `pdo_mysql`, `mbstring`, `xml`), Composer et un serveur web (Apache ou Nginx) dont la racine pointe sur `public/`.
2. Déposer le projet, puis `composer install --no-dev --optimize-autoloader`.
3. Copier `.env.example` en `.env` ; renseigner la base (chemin du fichier SQLite du CRM, ou adresse du serveur MySQL quand il existe), `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` ; puis `php artisan key:generate`.
4. Lancer `php artisan migrate --force` sur la base commune : seule la table `appointment_requests` est créée. **Ne jamais lancer `migrate:fresh` sur cette base**, car la commande supprime aussi les tables du CRM.
5. Lancer `php artisan config:cache`, `php artisan route:cache` et `php artisan view:cache`.
6. Donner au serveur web les droits d’écriture sur `storage/` et `bootstrap/cache/` (et, en SQLite, sur le fichier de base et son dossier).
7. Avec un serveur MySQL : ouvrir son port 3306 au seul serveur web de la DMZ (routeur filtrant).

Les assets compilés sont livrés dans `public/build` ; `npm run build` n’est nécessaire qu’après une modification du CSS ou du JS.

## 7. Extraits de code commentés

Enregistrement d’une demande (`app/Http/Controllers/AppointmentRequestController.php`) :

```php
// La demande et sa ligne d’audit (INSERT) sont écrites ensemble ou pas du tout.
$appointmentRequest = DB::transaction(fn () => AppointmentRequest::create([
    ...$request->safe()->except('website'),
    'status' => AppointmentRequest::STATUS_REQUESTED,
]));
```

Journalisation d’une modification (`app/Observers/AppointmentRequestObserver.php`) :

```php
public function updated(AppointmentRequest $request): void
{
    // Seuls les champs réellement modifiés sont conservés (hors updated_at).
    $after = collect($request->getChanges())->except('updated_at');

    if ($after->isEmpty()) {
        return;
    }

    $before = $after->keys()->mapWithKeys(fn ($field) => [$field => $request->getOriginal($field)]);
    $this->log($request, 'UPDATE', $before->all(), $after->all());
}
```

Prix lu dans la colonne `price` du CRM (`app/Models/Product.php`) :

```php
public function formattedPrice(): string
{
    return number_format((float) $this->price, 2, ',', ' ').' €';
}
```
