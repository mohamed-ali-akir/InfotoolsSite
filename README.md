# InfoTools – Site vitrine (AP BTS SIO, SLAM mission 3)

[![Tests](https://github.com/mohamed-ali-akir/InfotoolsSite/actions/workflows/tests.yml/badge.svg)](https://github.com/mohamed-ali-akir/InfotoolsSite/actions/workflows/tests.yml)

Site internet de présentation de la société **InfoTools**, éditeur de logiciels de gestion et intégrateur d’infrastructure :

- présentation de l’entreprise ;
- produits phares lus dans la **base commune du CRM** (table `products` : prix en euros dans `price`, référence `sku`) ;
- formulaire de demande de rendez-vous : la demande est enregistrée dans `appointment_requests`, sans commercial (`status = requested`), puis le **responsable** l’affecte à un commercial ;
- chaque demande déposée est journalisée dans `audit_logs`, le journal commun aux quatre applications (`INSERT`, avec l’adresse IP) ;
- validation côté serveur de l’e-mail, du téléphone et du message, doublée d’une aide à la saisie en JavaScript.

Technologies : HTML (gabarits Blade), CSS (Tailwind CSS), JavaScript, PHP 8.4 / Laravel 13, MySQL (ou SQLite pour un essai local), tests Pest.

## Dépôt GitHub

Code source : **https://github.com/mohamed-ali-akir/InfotoolsSite**

```bash
git clone https://github.com/mohamed-ali-akir/InfotoolsSite.git
```

À chaque push, GitHub Actions (`.github/workflows/tests.yml`) installe le projet en PHP 8.4 avec Pest 5 et lance les tests sur SQLite et sur MySQL 8.4. Il importe ensuite le schéma et le jeu d’essai du CRM (dépôt `mohamed-ali-akir/infotools`), y lance la migration du site et vérifie que les prix du catalogue s’affichent. Pour finir, il exécute les requêtes d’analyse, contrôle la couverture (minimum 60 %) et compile le CSS et le JS.

## Installation

Prérequis : PHP ≥ 8.4.1 avec les extensions `pdo_mysql` (ou `pdo_sqlite`), `mbstring`, `xml` ; Composer ; Node.js ≥ 20 (seulement pour recompiler le CSS et le JS).

```bash
composer install
cp .env.example .env
php artisan key:generate
```

### Base commune du CRM (cas normal)

Le site utilise **la même base MySQL que le CRM** : le schéma est créé par les migrations du CRM (`docs/SCHEMA-COMMUN.md` du dépôt CRM). Le site lit `products` et écrit dans `appointment_requests` et `audit_logs`.

1. Renseigner dans `.env` l’adresse et le compte de la base du CRM : `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`. Le pilote s’écrit en minuscules : `DB_CONNECTION=mysql`.

2. Créer la seule table propre au site :

   ```bash
   php artisan migrate
   ```

   Seule `create_appointment_requests_table` s’exécute. Les migrations `2026_10_14_*` sont des copies conformes de celles du CRM : elles sont déjà enregistrées dans la base, donc Laravel ne les rejoue pas.

3. Facultatif : ajouter le scénario de demandes de rendez-vous, qui utilise les comptes existants du CRM :

   ```bash
   php artisan db:seed --class=AppointmentRequestSeeder
   ```

**Ne pas lancer `migrate:fresh` sur la base commune** : cette commande supprime toutes les tables, y compris celles du CRM.

### Base autonome (essai du site seul, sans le CRM)

Créer une base vide, puis :

```bash
php artisan migrate:fresh --seed
```

Les migrations recréent le schéma du CRM (copie conforme). Le jeu d’essai ajoute le catalogue et les comptes du CRM, puis le scénario de demandes.

### Essai rapide sans MySQL (SQLite)

Pour une base autonome en SQLite : dans `.env`, remplacer le bloc `DB_*` par `DB_CONNECTION=sqlite`, créer le fichier de base vide, puis charger le jeu d’essai :

```bash
php -r "touch('database/database.sqlite');"
```

```bash
php artisan migrate:fresh --seed
```

### Lancer le site

```bash
php artisan serve
```

Puis ouvrir http://localhost:8000. Le CSS et le JS sont déjà compilés dans `public/build` : Node.js n’est pas nécessaire pour faire tourner le site. Après une modification de `resources/css` ou `resources/js` :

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

45 tests, 116 assertions, couverture 100 % du dossier `app/` : validation serveur, XSS, injection, limitation de débit, journal d’audit, jeu d’essai, requêtes d’analyse, prix lus dans la colonne `price` du CRM, pages et e-mail. Détail dans [docs/plan-et-rapport-tests-mission3.md](docs/plan-et-rapport-tests-mission3.md).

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
