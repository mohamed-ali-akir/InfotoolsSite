# Comptes rendus de réunions – Mission 3

Un compte rendu par séance d’AP. Groupe : Mohamed Ali Akir et Wesley Abdallah. Les dates et le travail réalisé sont repris de l’historique des fichiers du projet.

---

## Réunion du 30/09/2026 – Lancement

- **Participants** : Mohamed Ali Akir, Wesley Abdallah
- **Ordre du jour** : lecture du cahier des charges, répartition des missions, choix des technologies.
- **Travail réalisé** : création du projet Laravel.
- **Décisions** : site vitrine en Laravel (HTML/CSS/JS via Blade et Tailwind), base MySQL commune avec le CRM.
- **Actions pour la séance suivante** : maquette des pages, modèle de données.

---

## Réunion du 18/11/2026 – Modèle de données

- **Participants** : Mohamed Ali Akir, Wesley Abdallah
- **Travail réalisé** : migration des tables `products`, `appointments`, `audit_logs` ; seeder des produits ; installation de Pest.
- **Points d’attention** : le format du journal d’audit doit être identique pour les trois applications.
- **Actions** : développer les pages et le formulaire.

---

## Réunion du 25/11/2026 – Développement

- **Participants** : Mohamed Ali Akir, Wesley Abdallah
- **Travail réalisé** : contrôleurs, vues, formulaire de rendez-vous avec validation serveur, observer d’audit, premiers tests automatisés, plan de tests de sécurité.
- **Actions** : raccorder le site à la base MySQL du serveur de bases de données.

---

## Réunion du 02/12/2026 – Intégration

- **Participants** : Mohamed Ali Akir, Wesley Abdallah
- **Travail réalisé** : essais de connexion à MySQL.
- **Problème rencontré** : erreur « Database connection [MySQL] not configured » ; le nom du pilote doit être écrit en minuscules (`mysql`).
- **Actions** : corriger la configuration, compléter le jeu d’essai et la documentation.

---

## Réunion du 09/12/2026 – Corrections avant évaluation

- **Participants** : Mohamed Ali Akir, Wesley Abdallah
- **Travail réalisé** : contenu du site recentré sur InfoTools (présentation, catalogue de logiciels) ; configuration de la base corrigée ; jeu d’essai (1 responsable, 3 commerciaux, scénario de rendez-vous) ; journal d’audit étendu aux UPDATE et DELETE ; 45 tests automatisés (couverture 100 %), exécutés sur SQLite, MySQL 8.4 et la base commune du CRM ; documentation technique et utilisateur ; export du journal d’audit.
- **Problème constaté** : branché sur la base commune, le site affichait des prix à 0,00 €. Il lisait `price_cents`, alors que la table `products` du CRM stocke le prix dans `price`.
- **Correction** : le site est aligné sur le schéma commun du CRM (`SCHEMA-COMMUN.md`). Il lit `price` et `sku`, enregistre les demandes dans `appointment_requests` et remplit `ip` dans le journal. Les produits phares sont choisis par référence dans la configuration. Un test d’intégration sur le schéma du CRM est ajouté dans GitHub Actions.
- **Décisions** : le serveur de bases de données et l’Active Directory (partie SISR) ne sont pas encore installés ; comme le CRM, le site utilise donc SQLite et se branche sur le fichier du CRM (`DB_DATABASE`). Le passage à MySQL ne demandera qu’un changement du `.env` (déjà testé dans GitHub Actions). Nouvelle charte graphique orange terracotta et anthracite (plusieurs groupes ont choisi le bleu et blanc ; ni bleu ni violet). Livrer les assets compilés (`public/build`) ; retirer du rendu `.env`, `vendor`, `node_modules` et les logs.
- **Actions** : code publié sur GitHub (https://github.com/mohamed-ali-akir/InfotoolsSite) ; passer sur MySQL quand le serveur SISR sera prêt.

---

## Modèle pour les prochaines réunions

```
## Réunion du JJ/MM/AAAA – Objet
- Participants :
- Ordre du jour :
- Travail réalisé depuis la dernière réunion :
- Problèmes rencontrés :
- Décisions :
- Actions (qui / quoi / pour quand) :
```
