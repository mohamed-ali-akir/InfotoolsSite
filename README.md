# InfoTools – Site vitrine (AP BTS SIO, SLAM mission 3)

[![Tests](https://github.com/mohamed-ali-akir/InfotoolsSite/actions/workflows/tests.yml/badge.svg)](https://github.com/mohamed-ali-akir/InfotoolsSite/actions/workflows/tests.yml)

Site internet de présentation de la société **InfoTools**, éditeur de logiciels de gestion et intégrateur d’infrastructure :

- présentation de l’entreprise ;
- produits phares lus dans la base de données (table `products` partagée avec le CRM) ;
- formulaire de demande de rendez-vous : la demande est enregistrée sans commercial (`status = requested`), puis le **responsable** l’affecte à un commercial depuis le CRM ;
- chaque demande déposée est journalisée dans `audit_logs` (`INSERT`) ;
- validation côté serveur de l’e-mail, du téléphone et du message, doublée d’une aide à la saisie en JavaScript.

Technologies : HTML (gabarits Blade), CSS (Tailwind CSS), JavaScript, PHP 8.4 / Laravel 13, MySQL (ou SQLite pour un essai local), tests Pest.

## Dépôt GitHub

Code source : **https://github.com/mohamed-ali-akir/InfotoolsSite**

```bash
git clone https://github.com/mohamed-ali-akir/InfotoolsSite.git
```

À chaque push, GitHub Actions (`.github/workflows/tests.yml`) installe le projet en PHP 8.4 avec Pest 5, lance les tests sur SQLite et sur MySQL 8.4, charge le jeu d’essai, exécute les requêtes d’analyse, vérifie la couverture (minimum 60 %) et compile le CSS et le JS.

## Installation

Prérequis : PHP ≥ 8.4.1 avec les extensions `pdo_mysql` (ou `pdo_sqlite`), `mbstring`, `xml` ; Composer ; Node.js ≥ 20 (seulement pour recompiler le CSS et le JS).

```bash
composer install
cp .env.example .env
php artisan key:generate
```

### Base de données MySQL (cible : serveur de bases de données du groupe)

1. Créer la base et l’utilisateur (sur le serveur MySQL/MariaDB) :

   ```sql
   CREATE DATABASE infotools CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'infotools'@'%' IDENTIFIED BY 'mot-de-passe';
   GRANT ALL PRIVILEGES ON infotools.* TO 'infotools'@'%';
   ```

2. Renseigner `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` dans `.env`. Le pilote s’écrit en minuscules : `DB_CONNECTION=mysql`.

3. Créer les tables et charger le jeu d’essai :

   ```bash
   php artisan migrate:fresh --seed
   ```

### Essai rapide sans MySQL (SQLite)

Dans `.env`, remplacer le bloc `DB_*` par `DB_CONNECTION=sqlite`, créer le fichier de base vide, puis charger le jeu d’essai :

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

`php artisan migrate:fresh --seed` crée :

| Compte | Rôle | E-mail |
|---|---|---|
| Claire Dubois | responsable | claire.dubois@infotools.local |
| Julien Morel | commercial | julien.morel@infotools.local |
| Sarah Benali | commercial | sarah.benali@infotools.local |
| Thomas Lefèvre | commercial | thomas.lefevre@infotools.local |

Mot de passe de tous les comptes : `password` (comptes de test uniquement, à changer en production).

Il crée aussi 6 produits (4 produits phares) et un scénario de rendez-vous sur plusieurs commerciaux : 8 demandes déposées sur le site, 6 affectations par le responsable, un rendez-vous déplacé 3 fois, un rendez-vous clos, 2 suppressions. Le journal d’audit contient alors des `INSERT`, `UPDATE` et `DELETE`, et les deux requêtes d’analyse renvoient un résultat.

## Tests

```bash
php artisan test
```

42 tests, 104 assertions, couverture 100 % du dossier `app/` : validation serveur, XSS, injection, limitation de débit, journal d’audit, jeu d’essai, requêtes d’analyse, pages et e-mail. Détail dans [docs/plan-et-rapport-tests-mission3.md](docs/plan-et-rapport-tests-mission3.md).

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
app/Models/                 Product, Appointment, AuditLog, User
app/Observers/              AppointmentObserver (journal d’audit)
database/migrations/        tables products, appointments, audit_logs, rôle des utilisateurs
database/seeders/           catalogue, comptes et scénario de rendez-vous
resources/views/            gabarit commun, accueil, fiche produit, mentions légales, e-mail
resources/css/app.css       charte graphique (Tailwind CSS)
resources/js/app.js         aide à la saisie du formulaire
routes/web.php              routes du site (dépôt de RDV limité à 5 par minute)
tests/                      tests Pest (Unit et Feature)
```
