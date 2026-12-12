# InfoTools – Site vitrine (AP BTS SIO, SLAM mission 3)

[![Tests](https://github.com/mohamed-ali-akir/InfotoolsSite/actions/workflows/tests.yml/badge.svg)](https://github.com/mohamed-ali-akir/InfotoolsSite/actions/workflows/tests.yml)

Site internet de présentation de la société **InfoTools**, éditeur de logiciels de gestion et intégrateur d’infrastructure :

- présentation de l’entreprise ;
- produits phares lus dans la **base commune du CRM** (table `products` : prix en euros dans `price`, référence `sku`) ;
- formulaire de demande de rendez-vous : la demande est enregistrée dans `appointment_requests`, sans commercial (`status = requested`), puis le **responsable** l’affecte à un commercial ;
- chaque demande déposée est journalisée dans `audit_logs`, le journal commun aux quatre applications (`INSERT`, avec l’adresse IP) ;
- validation côté serveur de l’e-mail, du téléphone et du message, doublée d’une aide à la saisie en JavaScript.

Technologies : HTML (gabarits Blade), CSS (Tailwind CSS), JavaScript, PHP 8.4 / Laravel 13, SQLite (comme le CRM) ou MySQL, tests Pest.

## Dépôt GitHub

Code source : **https://github.com/mohamed-ali-akir/InfotoolsSite**

```bash
git clone https://github.com/mohamed-ali-akir/InfotoolsSite.git
```

À chaque push, GitHub Actions (`.github/workflows/tests.yml`) installe le projet en PHP 8.4 avec Pest 5 et lance les tests sur SQLite et sur MySQL 8.4. Il installe ensuite le CRM (dépôt `mohamed-ali-akir/infotools`) avec sa base SQLite, comme le font ses développeurs, branche le site sur ce fichier et vérifie que seule la table du site est ajoutée et que les prix du catalogue s’affichent. Il refait la même vérification avec le schéma du CRM importé dans MySQL 8.4. Pour finir, il exécute les requêtes d’analyse, contrôle la couverture (minimum 60 %) et compile le CSS et le JS.

## Installation

Prérequis : PHP ≥ 8.4.1 avec les extensions `pdo_sqlite` (ou `pdo_mysql`), `mbstring`, `xml` ; Composer ; Node.js ≥ 20 (seulement pour recompiler le CSS et le JS).

**Installation en une commande** (premier lancement, Herd ou autre) :

```bash
composer setup
```

Elle installe les dépendances, crée `.env` et la clé, crée la base SQLite avec le jeu d’essai si elle n’existe pas, applique les migrations et vide les caches. Sur une base existante (celle du site ou celle du CRM), elle ne fait qu’ajouter les nouvelles migrations : elle n’efface jamais de données. Une ancienne base du site, d’avant l’alignement sur le schéma du CRM, est renommée en `database.sqlite.ancien` puis recréée.

**Mise à jour** après des corrections publiées sur GitHub :

```bash
git pull
```

```bash
composer mise-a-jour
```

Le CRM et le site utilisent **SQLite** tant que le serveur de bases de données (partie SISR) n’est pas prêt. Le site lit `products` et `users` (schéma du CRM) et écrit dans `appointment_requests` et `audit_logs`.

### Cas 1 – Base commune : le fichier SQLite du CRM

Le CRM doit être installé sur la même machine et sa base créée (`php artisan migrate:fresh --seed` dans le dossier du CRM).

1. Dans le `.env` du site, décommenter `DB_DATABASE` et y mettre le **chemin absolu** du fichier du CRM, avec des barres `/` même sous Windows :

   ```
   DB_CONNECTION=sqlite
   DB_DATABASE="C:/projets/infotools/database/database.sqlite"
   ```

2. Ajouter au fichier la seule table propre au site :

   ```bash
   php artisan migrate
   ```

   Seule `create_appointment_requests_table` s’exécute. Les migrations `0001_01_01_*` et `2026_10_14_*` portent les mêmes noms que celles du CRM : elles sont déjà enregistrées dans la base, donc Laravel ne les rejoue pas.

3. Facultatif : ajouter le scénario de demandes de rendez-vous, qui utilise les comptes du CRM (Claire Leroy, Alice Martin, Bob Durand, David Moreau) :

   ```bash
   php artisan db:seed --class=AppointmentRequestSeeder
   ```

**Ne pas lancer `migrate:fresh` depuis le site sur la base commune** : cette commande supprime toutes les tables, y compris celles du CRM. À l’inverse, quand le CRM relance `migrate:fresh --seed`, la table `appointment_requests` disparaît : relancer alors `php artisan migrate` (et le seeder) côté site.

### Cas 2 – Base propre au site (essai sans le CRM)

Laisser `DB_DATABASE` en commentaire : le site utilise `database/database.sqlite`. Créer le fichier vide puis charger le jeu d’essai :

```bash
php -r "touch('database/database.sqlite');"
```

```bash
php artisan migrate:fresh --seed
```

Les migrations recréent le schéma du CRM (copie conforme). Le jeu d’essai ajoute le catalogue et les comptes du CRM, puis le scénario de demandes.

### Plus tard – base MySQL commune

Quand le serveur MySQL existe, remplacer le bloc `DB_*` du `.env` par celui indiqué en commentaire dans `.env.example` (`DB_CONNECTION=mysql`, `DB_HOST`…), puis procéder comme au cas 1 (`php artisan migrate`). Le site est testé sur MySQL 8.4 à chaque push.

### Lancer le site

```bash
php artisan serve
```

Puis ouvrir http://localhost:8000.

**Avec Laravel Herd (Windows)** : placer le dossier dans `C:\Users\<vous>\Herd\site-vitrine` et choisir PHP 8.4 dans Herd. Le site est servi directement sur http://site-vitrine.test, sans `php artisan serve` (mettre `APP_URL=http://site-vitrine.test` dans le `.env`). Ce cas est testé à chaque push sur un poste Windows de GitHub Actions.

Le CSS et le JS sont déjà compilés dans `public/build` : Node.js n’est pas nécessaire pour faire tourner le site. Après une modification de `resources/css` ou `resources/js` :

```bash
npm ci
npm run build
```

Les polices sont embarquées (paquets `@fontsource`) : le build fonctionne sans accès Internet.

## Jeu d’essai

Le jeu d’essai reprend les comptes et le catalogue du CRM. Il utilise `firstOrCreate` : sur la base commune, il ne modifie rien de ce qui existe déjà.

| Compte (identifiant AD) | Nom | Rôle |
|---|---|---|
| claire.leroy | Claire Leroy | responsable |
| alice.martin | Alice Martin | commercial |
| bob.durand | Bob Durand | commercial |
| david.moreau | David Moreau | commercial |

En base autonome, le mot de passe local de ces comptes est `password`. Il sert uniquement aux tests : dans le CRM, la connexion passe par l’Active Directory.

Catalogue : 8 produits, avec les mêmes références et les mêmes prix que le CRM. Les 4 produits phares sont `IT-CRM-PRO`, `IT-FACT`, `IT-STOCK` et `IT-MOBILE`. Pour en changer, renseigner `VITRINE_FEATURED_SKUS` dans `.env`.

Scénario de demandes (`AppointmentRequestSeeder`) :
- 8 demandes déposées sur le site ;
- 6 affectations par le responsable ;
- une demande décalée 3 fois dans la semaine ;
- 2 suppressions.

Le journal d’audit contient alors des `INSERT`, `UPDATE` et `DELETE`, et les deux requêtes d’analyse renvoient un résultat.

## Tests

```bash
php artisan test
```

50 tests, 133 assertions, couverture 100 % du dossier `app/` : validation serveur, XSS, injection, limitation de débit, journal d’audit, jeu d’essai, requêtes d’analyse, prix lus dans la colonne `price` du CRM, pages et e-mail, installation sans perte de données. Détail dans [docs/plan-et-rapport-tests-mission3.md](docs/plan-et-rapport-tests-mission3.md).

## Documentation

| Document | Contenu |
|---|---|
| [docs/documentation-technique.md](docs/documentation-technique.md) | Architecture, base de données, journal d’audit, sécurité, déploiement |
| [docs/documentation-utilisateur.md](docs/documentation-utilisateur.md) | Utilisation du site, avec captures d’écran (IHM) |
| [docs/plan-et-rapport-tests-mission3.md](docs/plan-et-rapport-tests-mission3.md) | Plan de tests de sécurité et rapport d’exécution |
| [docs/requetes-analyse-audit.sql](docs/requetes-analyse-audit.sql) | Requêtes d’analyse du journal (MySQL et SQLite) |
| [docs/exports/](docs/exports/) | Export du journal d’audit, résultats des requêtes et des tests |
| [docs/dossier-projet/](docs/dossier-projet/) | Gantt prévisionnel et réel, devis, comptes rendus de réunions |

## Structure

```
app/Http/Controllers/       HomeController, ProductController, AppointmentRequestController
app/Http/Requests/          StoreAppointmentRequest (validation serveur)
app/Models/                 Product, AppointmentRequest, AuditLog, User
app/Observers/              AppointmentRequestObserver (journal d’audit)
config/vitrine.php          références des produits phares
database/migrations/        copies conformes des migrations du CRM + table appointment_requests
database/seeders/           catalogue et comptes du CRM, scénario de demandes
resources/views/            gabarit commun, accueil, fiche produit, mentions légales, e-mail
resources/css/app.css       charte graphique (Tailwind CSS)
resources/js/app.js         aide à la saisie du formulaire
routes/web.php              routes du site (dépôt de RDV limité à 5 par minute)
tests/                      tests Pest (Unit et Feature)
```

## Licence

Code sous licence [MIT](LICENSE).
