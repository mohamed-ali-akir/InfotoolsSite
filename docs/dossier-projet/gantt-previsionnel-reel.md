# Diagramme de Gantt – Mission 3 (site vitrine)

Séances d’AP le mercredi. Jalons du sujet : 30/09/2026 (Gantt prévisionnel, devis), 02/12/2026 (rapports, Gantt réel, documentation), 09/12/2026 (évaluation).

- **Prévisionnel** : planning établi au lancement d’après le calendrier du sujet.
- **Réel** : reconstitué d’après les dates de modification des fichiers du projet (création le 30/09, modèle de données le 18/11, développement le 25/11, essais MySQL le 02/12, corrections le 09/12).

## Prévisionnel

```mermaid
gantt
    title Mission 3 – prévisionnel
    dateFormat YYYY-MM-DD
    axisFormat %d/%m
    section Analyse
    Analyse du besoin, maquette        :p1, 2026-09-30, 7d
    Modèle de données partagé (CRM)    :p2, 2026-10-07, 7d
    section Développement
    Mise en place Laravel + MySQL      :p3, 2026-10-14, 7d
    Pages accueil et produits          :p4, 2026-11-04, 7d
    Formulaire RDV + validation        :p5, 2026-11-11, 7d
    Journal d’audit                    :p6, 2026-11-18, 7d
    section Qualité et livraison
    Tests, sécurité                    :p7, 2026-11-25, 7d
    Documentation, rapports            :p8, 2026-11-25, 7d
    Livraison des rapports             :milestone, 2026-12-02, 0d
    Évaluation                         :milestone, 2026-12-09, 0d
```

## Réel

```mermaid
gantt
    title Mission 3 – réel
    dateFormat YYYY-MM-DD
    axisFormat %d/%m
    section Analyse
    Création du projet Laravel         :r1, 2026-09-30, 1d
    Modèle de données, seeders         :r2, 2026-11-18, 1d
    section Développement
    Contrôleurs, vues, formulaire, audit :r3, 2026-11-25, 1d
    Raccordement MySQL (échecs de configuration) :crit, r4, 2026-12-02, 1d
    section Qualité et livraison
    Tests automatisés                  :r5, 2026-11-25, 1d
    Corrections, documentation, jeu d’essai :crit, r6, 2026-12-09, 1d
    Évaluation                         :milestone, 2026-12-09, 0d
```

## Comparaison

| Tâche | Prévu | Réel | Écart / cause |
|---|---|---|---|
| Analyse, maquette | 30/09 → 06/10 | 30/09 | conforme |
| Modèle de données | 07/10 → 13/10 | 18/11 | + 6 semaines : priorité donnée aux autres missions |
| Pages accueil et produits | 04/11 → 10/11 | 25/11 | + 2 semaines |
| Formulaire et validation | 11/11 → 17/11 | 25/11 | + 1 semaine |
| Journal d’audit | 18/11 → 24/11 | 25/11 | + 1 jour |
| Raccordement MySQL | 14/10 | 02/12 → 09/12 | erreur de configuration (`DB_CONNECTION=MySQL` au lieu de `mysql`), corrigée le 09/12 |
| Tests, sécurité | 25/11 → 01/12 | 25/11 puis 09/12 | complétés le 09/12 (45 tests, couverture 100 %, exécutés sur SQLite, MySQL 8.4 et la base commune du CRM) |
| Documentation, rapports | 25/11 → 01/12 | 09/12 | + 1 semaine |
| Contenu InfoTools | inclus dans les pages | 09/12 | le site présentait d’abord une autre entreprise ; contenu corrigé |
| Alignement sur le schéma commun du CRM | 07/10 → 13/10 (modèle de données partagé) | 09/12 | le site avait son propre schéma (prix à 0 € sur la base commune) ; aligné sur `products.price`, `sku` et `appointment_requests` |

Les diagrammes s’affichent sur GitHub (format Mermaid). Ils peuvent aussi être recopiés dans GanttProject ou Excel.
