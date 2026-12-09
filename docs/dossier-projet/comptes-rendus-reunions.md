# Comptes rendus de réunions – Mission 3

Un compte rendu par séance d’AP. Les dates et le travail réalisé ci-dessous sont repris de l’historique des fichiers du projet. Les participants, la durée et les décisions prises à l’oral doivent être complétés par le groupe avant le rendu.

---

## Réunion du 30/09/2026 – Lancement

- **Participants** : (à compléter)
- **Ordre du jour** : lecture du cahier des charges, répartition des missions, choix des technologies.
- **Travail réalisé** : création du projet Laravel.
- **Décisions** : site vitrine en Laravel (HTML/CSS/JS via Blade et Tailwind), base MySQL commune avec le CRM.
- **Actions pour la séance suivante** : maquette des pages, modèle de données.

---

## Réunion du 18/11/2026 – Modèle de données

- **Participants** : (à compléter)
- **Travail réalisé** : migration des tables `products`, `appointments`, `audit_logs` ; seeder des produits ; installation de Pest.
- **Points d’attention** : le format du journal d’audit doit être identique pour les trois applications.
- **Actions** : développer les pages et le formulaire.

---

## Réunion du 25/11/2026 – Développement

- **Participants** : (à compléter)
- **Travail réalisé** : contrôleurs, vues, formulaire de rendez-vous avec validation serveur, observer d’audit, premiers tests automatisés, plan de tests de sécurité.
- **Actions** : raccorder le site à la base MySQL du serveur de bases de données.

---

## Réunion du 02/12/2026 – Intégration

- **Participants** : (à compléter)
- **Travail réalisé** : essais de connexion à MySQL.
- **Problème rencontré** : erreur « Database connection [MySQL] not configured » ; le nom du pilote doit être écrit en minuscules (`mysql`).
- **Actions** : corriger la configuration, compléter le jeu d’essai et la documentation.

---

## Réunion du 09/12/2026 – Corrections avant évaluation

- **Participants** : (à compléter)
- **Travail réalisé** : contenu du site recentré sur InfoTools (présentation, catalogue de logiciels) ; configuration MySQL corrigée ; jeu d’essai (1 responsable, 3 commerciaux, scénario de rendez-vous) ; journal d’audit étendu aux UPDATE et DELETE ; 42 tests automatisés (couverture 100 %), exécutés sur SQLite et MariaDB ; documentation technique et utilisateur ; export du journal d’audit.
- **Décisions** : livrer les assets compilés (`public/build`) ; retirer du rendu `.env`, `vendor`, `node_modules` et les logs.
- **Actions** : code publié sur GitHub (https://github.com/mohamed-ali-akir/InfotoolsSite) ; compléter les participants des comptes rendus.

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
