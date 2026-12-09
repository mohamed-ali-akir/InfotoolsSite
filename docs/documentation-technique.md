# Documentation technique – Site vitrine InfoTools

## 1. Rôle dans le projet

Le site vitrine est la façade publique d’InfoTools (mission 3 SLAM). Il partage sa base MySQL avec le CRM lourd (mission 1) et le CRM web (mission 2) :

```
Visiteur ──► Site vitrine (Laravel) ──► MySQL « infotools » ◄── CRM C# / CRM web Laravel
                 │ lit products                          │
                 │ écrit appointments (requested)        │ le responsable affecte la demande
                 └ écrit audit_logs (INSERT)             └ UPDATE / DELETE tracés dans audit_logs
```

Hébergement prévu : serveur web de la DMZ (partie SISR) ; la base est sur le serveur de bases de données du LAN.

## 2. Architecture (MVC Laravel)

| Couche | Fichier | Rôle |
|---|---|---|
| Routes | `routes/web.php` | `GET /`, `GET /produits/{slug}`, `GET /mentions-legales`, `POST /rendez-vous` (limité à 5 envois par minute et par adresse IP) |
| Contrôleurs | `HomeController` | Charge les produits phares (`is_featured = true`) |
| | `ProductController` | Fiche d’un produit, retrouvé par son slug (404 si inconnu) |
| | `AppointmentRequestController` | Valide, enregistre la demande dans une transaction, envoie l’e-mail de confirmation |
| Validation | `StoreAppointmentRequest` | Règles serveur et messages d’erreur en français |
| Modèles | `Product`, `Appointment`, `AuditLog`, `User` | Accès aux tables, logique d’affichage (prix, disponibilité) |
| Observer | `AppointmentObserver` | Écrit le journal d’audit à chaque création, modification ou suppression |
| Vues | `resources/views/` | Gabarit commun `components/layouts/site.blade.php`, accueil, fiche produit, mentions légales, e-mail |
| Front | `resources/css/app.css`, `resources/js/app.js` | Charte graphique Tailwind ; aide à la saisie du formulaire |

## 3. Base de données

Migrations : `database/migrations/`.

**products** – catalogue partagé avec le CRM

| Colonne | Type | Remarque |
|---|---|---|
| id | bigint | clé primaire |
| name, slug | varchar | slug unique, utilisé dans l’URL |
| description | text | |
| price_cents | int non signé | prix HT en centimes (évite les arrondis des flottants) |
| stock | int non signé | « Sur commande » à 0, « Dernières licences » jusqu’à 10 |
| is_featured | booléen indexé | produit phare affiché sur l’accueil |

**appointments** – demandes de rendez-vous

| Colonne | Type | Remarque |
|---|---|---|
| prospect_name, prospect_email, prospect_phone, message | | saisis par le visiteur |
| preferred_at | datetime, nullable | date souhaitée |
| status | varchar(20) indexé | `requested` → `assigned` → `done` |
| commercial_id | FK users, nullable | null tant que le responsable n’a pas affecté la demande |

**audit_logs** – journal d’audit (champs minimum demandés par le sujet)

| Colonne | Contenu |
|---|---|
| user_id | auteur de l’action (null pour un visiteur du site) |
| table_name, row_id | ligne concernée |
| action | `INSERT`, `UPDATE` ou `DELETE` |
| changed | JSON `{"before": …, "after": …}` ; pour un UPDATE, seuls les champs modifiés |
| created_at | horodatage |

**users** – comptes internes, avec la colonne `role` (`responsable` ou `commercial`).

## 4. Journal d’audit

L’observer `AppointmentObserver` est attaché au modèle `Appointment` (`#[ObservedBy]`). Toute écriture passant par Eloquent est tracée, quel que soit l’auteur :

- dépôt d’une demande sur le site → `INSERT`, `user_id` null ;
- affectation par le responsable → `UPDATE` avec l’état avant et après ;
- suppression → `DELETE` avec l’état avant.

Le CRM C#, qui n’utilise pas Eloquent, doit écrire lui-même dans `audit_logs` (ou par trigger SQL) avec le même format.

Requêtes d’analyse : `docs/requetes-analyse-audit.sql` (versions MySQL et SQLite).

## 5. Sécurité

| Mesure | Mise en œuvre |
|---|---|
| Validation serveur | `StoreAppointmentRequest` : e-mail `email:rfc,filter` (refuse `nom@localhost`), téléphone français par expression régulière, message de 10 à 1 000 caractères, date future |
| Injection SQL | Requêtes paramétrées d’Eloquent ; la validation refuse en plus les caractères hors format |
| XSS | Échappement systématique par Blade (`{{ }}`) |
| CSRF | Jeton `@csrf` dans le formulaire, contrôlé par Laravel (HTTP 419 sinon) |
| Affectation de masse | Seuls les champs validés sont enregistrés ; `status` et `commercial_id` sont imposés par le contrôleur |
| Spam | Champ piège `website` invisible, limite de 5 envois par minute (HTTP 429) |
| Intégrité | Demande et ligne d’audit écrites dans une même transaction |
| Configuration | `.env` exclu du dépôt ; en production `APP_DEBUG=false` |

## 6. Déploiement sur le serveur web de la DMZ

1. Installer PHP 8.4 (extensions `pdo_mysql`, `mbstring`, `xml`), Composer et un serveur web (Apache ou Nginx) dont la racine pointe sur `public/`.
2. Déposer le projet, puis `composer install --no-dev --optimize-autoloader`.
3. Copier `.env.example` en `.env` ; renseigner l’adresse du serveur MySQL, `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` ; puis `php artisan key:generate`.
4. Lancer `php artisan migrate --force`. Pour charger le jeu d’essai : `php artisan db:seed --force`.
5. Lancer `php artisan config:cache`, `php artisan route:cache` et `php artisan view:cache`.
6. Donner au serveur web les droits d’écriture sur `storage/` et `bootstrap/cache/`.
7. Ouvrir le port 3306 du serveur MySQL au seul serveur web de la DMZ (routeur filtrant).

Les assets compilés sont livrés dans `public/build` ; `npm run build` n’est nécessaire qu’après une modification du CSS ou du JS.

## 7. Extraits de code commentés

Enregistrement d’une demande (`app/Http/Controllers/AppointmentRequestController.php`) :

```php
// La demande et sa ligne d’audit (INSERT) sont écrites ensemble ou pas du tout.
$appointment = DB::transaction(fn () => Appointment::create([
    ...$request->safe()->except('website'),
    'status' => Appointment::STATUS_REQUESTED,
]));
```

Journalisation d’une modification (`app/Observers/AppointmentObserver.php`) :

```php
public function updated(Appointment $appointment): void
{
    // Seuls les champs réellement modifiés sont conservés (hors updated_at).
    $after = collect($appointment->getChanges())->except('updated_at');

    if ($after->isEmpty()) {
        return;
    }

    $before = $after->keys()->mapWithKeys(fn ($field) => [$field => $appointment->getOriginal($field)]);
    $this->log($appointment, 'UPDATE', $before->all(), $after->all());
}
```
