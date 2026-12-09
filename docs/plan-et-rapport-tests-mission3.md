# Plan et rapport de tests – Mission 3 (site vitrine)

## 1. Plan de tests de sécurité

| # | Risque | Test réalisé | Résultat attendu | Test automatisé (Pest) |
|---|---|---|---|---|
| 1 | Validation serveur – e-mail | E-mail mal formé, sans domaine (`camille@localhost`), vide | Refus, erreur sur `prospect_email`, rien en base | `les saisies invalides sont refusées côté serveur` (3 cas) |
| 2 | Validation serveur – téléphone | `12345`, lettres dans le numéro | Refus, erreur sur `prospect_phone` | idem (2 cas) |
| 3 | Validation serveur – message | Moins de 10 caractères, plus de 1 000 | Refus, erreur sur `message` | idem (2 cas) |
| 4 | Validation serveur – date | Date passée | Refus, erreur sur `preferred_at` | idem |
| 5 | Injection SQL | `0612345678' OR '1'='1` dans le téléphone | Refus par la validation ; requêtes paramétrées par Eloquent | idem, cas « injection SQL » |
| 6 | XSS | `<script>alert(1)</script>` dans un champ | Texte échappé par Blade, jamais exécuté | `le script injecté est échappé à l’affichage` |
| 7 | Affectation de masse | Envoi de `status=assigned` et `assigned_user_id=1` par le visiteur | Ignorés : la demande reste `requested`, sans commercial | `le statut et le commercial ne peuvent pas être imposés par le visiteur` |
| 8 | Robots / spam | Champ piège `website` rempli | Demande refusée | cas « robot » du test 1 |
| 9 | Limitation de débit | 6 envois en 1 minute depuis la même adresse | 6ᵉ envoi : HTTP 429 | `le dépôt de demandes est limité à 5 par minute` |
| 10 | CSRF | Envoi sans jeton | HTTP 419 (protection native de Laravel, jeton `@csrf` dans le formulaire) | vérifié en ligne de commande (`curl -X POST` sans jeton : réponse 419) |
| 11 | Traçabilité – INSERT | Dépôt d’une demande valide | Ligne `INSERT` dans `audit_logs` (user_id null, table `appointment_requests`, row_id, après, IP, horodatage) | `une demande valide est enregistrée dans appointment_requests et journalisée en INSERT` |
| 14 | Compatibilité avec la base commune | Prix lus dans la colonne `price` du CRM ; migration du site sur la base du CRM | Prix affichés (390,00 €, jamais 0,00 €) ; seule `appointment_requests` est créée | `la page d’accueil affiche les quatre produits phares dans l’ordre choisi, avec leurs prix` + étapes « Base commune » de GitHub Actions |
| 12 | Traçabilité – UPDATE / DELETE | Affectation par le responsable, suppression par un commercial | Lignes `UPDATE` (avant → après) et `DELETE` avec l’auteur | `AuditLogTest` (3 tests) |
| 13 | Intégrité | Échec d’écriture du journal | Demande et ligne d’audit écrites dans la même transaction | revue de code (`AppointmentRequestController`) |

## 2. Rapport d’exécution

Exécution du 09/12/2026 par **GitHub Actions**, avec la configuration exigée par le projet : **PHP 8.4.28, Pest 5.3.7**, dépendances installées depuis `composer.lock`. Résultat : **42 tests réussis, 104 assertions, 0 échec**, sur les deux moteurs.

Run : https://github.com/mohamed-ali-akir/InfotoolsSite/actions/runs/48305635987 (workflow `.github/workflows/tests.yml`, relancé à chaque push)

| Étape du workflow | Résultat | Sortie |
|---|---|---|
| Tests – SQLite en mémoire (`phpunit.xml`) | 42/42 | [exports/resultats-tests.txt](exports/resultats-tests.txt) |
| Tests – MySQL 8.4 | 42/42 | [exports/resultats-tests-mysql.txt](exports/resultats-tests-mysql.txt) |
| Migrations et jeu d’essai sur MySQL 8.4 | réussi | [exports/ci-github-actions-php84.log](exports/ci-github-actions-php84.log) |
| Requêtes d’analyse sur MySQL 8.4 | 1 RDV modifié 4 fois ; 2 suppressions | [exports/resultats-requetes-analyse-ci-mysql84.txt](exports/resultats-requetes-analyse-ci-mysql84.txt) |
| Couverture (minimum 60 %) | 100 % | [exports/couverture.txt](exports/couverture.txt) |
| Build CSS / JS | réussi | journal complet ci-dessus |

![Exécution des tests](captures/08-execution-tests.png)

Les tests ont aussi été rejoués sur une machine de vérification (PHP 8.3, MariaDB 10.11), avec le même résultat (42/42).

Vérifications manuelles dans le navigateur (captures dans `docs/captures/`) :

| Vérification | Résultat | Capture |
|---|---|---|
| Erreurs détectées par JavaScript avant l’envoi | Messages affichés sous les champs, envoi bloqué | `03-formulaire-erreurs-js.png` |
| JavaScript désactivé : `camille@localhost`, `0612345678' OR '1'='1`, `<script>` | Refus serveur sur l’e-mail et le téléphone ; le script reste du texte | `04-formulaire-erreurs-serveur.png` |
| Demande valide | Message de confirmation, ligne `INSERT` n° 21 dans l’export du journal | `05-demande-envoyee.png` |
| Console du navigateur | Aucune erreur | – |

## 3. Journal d’audit

- Export complet de la base MySQL `infotools` (MariaDB 10.11) après `php artisan migrate:fresh --seed` et une demande déposée par le formulaire du site : [exports/audit_logs.csv](exports/audit_logs.csv) (21 lignes : 9 INSERT, 10 UPDATE, 2 DELETE ; la ligne 21 est la demande du site).
- Requêtes d’analyse : [requetes-analyse-audit.sql](requetes-analyse-audit.sql) ; résultats sur MariaDB 10.11 : [exports/resultats-requetes-analyse-mysql.txt](exports/resultats-requetes-analyse-mysql.txt) et sur MySQL 8.4 (GitHub Actions) : [exports/resultats-requetes-analyse-ci-mysql84.txt](exports/resultats-requetes-analyse-ci-mysql84.txt). La version SQLite est vérifiée par le test automatisé `les deux requêtes d’analyse renvoient des résultats sur le jeu d’essai`.

## 4. Couverture

Mesurée avec PCOV dans GitHub Actions (PHP 8.4) : **100 % des lignes du dossier `app/`** (exigence du sujet : au moins 60 %). Le workflow échoue si le taux descend sous 60 % (`--min=60`).

- Résumé : [exports/couverture.txt](exports/couverture.txt) et capture [captures/09-couverture.png](captures/09-couverture.png)
- Rapport détaillé, ligne par ligne : [exports/couverture-html/index.html](exports/couverture-html/index.html) (généré localement ; même taux que dans GitHub Actions en PHP 8.4)
- Format Clover (outils d’intégration continue) : [exports/couverture-clover.xml](exports/couverture-clover.xml)

![Couverture](captures/09-couverture.png)

**Classes incluses** (périmètre `<source>` de `phpunit.xml` : tout `app/`) :

| Classe | Couverture | Justification |
|---|---|---|
| `AppointmentRequestController`, `HomeController`, `ProductController` | 100 % | logique des pages et du dépôt de RDV |
| `StoreAppointmentRequest` | 100 % | validation serveur (exigence de la mission 3) |
| `Product`, `Appointment`, `User`, `AuditLog` | 100 % | logique métier (prix, disponibilité, affectation, rôles, JSON d’audit) |
| `AppointmentObserver` | 100 % | journal d’audit (exigence de la mission 3) |
| `AppointmentReceived`, `AppServiceProvider` | 100 % | e-mail de confirmation, démarrage de l’application |

**Exclus** (hors de `app/`, donc hors mesure) : vues Blade, migrations, seeders et fichiers de configuration. Comme pour la mission 2, ce sont des déclarations sans logique métier ; les vues et les seeders sont tout de même exercés par les tests de pages et du jeu d’essai.

Pour reproduire (extension PCOV ou Xdebug nécessaire) :

```bash
php artisan test --coverage
```

## 5. Rejouer les tests

```bash
php artisan test
```

Les tests utilisent une base SQLite en mémoire (`phpunit.xml`) : ils ne touchent pas la base MySQL.
