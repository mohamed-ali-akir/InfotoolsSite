# Documentation utilisateur – Site vitrine InfoTools

Ce guide s’adresse aux visiteurs du site (prospects) et à l’équipe commerciale qui traite leurs demandes.

## 1. Page d’accueil

Adresse : `/`. La page contient, de haut en bas :

1. **L’accroche** et deux boutons : « Demander un rendez-vous » (descend jusqu’au formulaire) et « Voir les produits ».
2. **L’entreprise** : ce que fait InfoTools (logiciels de gestion et infrastructure).
3. **Nos produits phares** : les produits mis en avant dans le CRM, avec leur description, leur disponibilité et leur tarif indicatif HT. Le nom d’un produit ouvre sa fiche.
4. **Le formulaire de rendez-vous.**

![Page d’accueil](captures/01-accueil.png)

Le site s’adapte aux téléphones :

![Accueil sur mobile](captures/06-accueil-mobile.png)

## 2. Fiche produit

Adresse : `/produits/<référence>`, par exemple `/produits/IT-CRM-PRO`. Elle reprend la description, le tarif HT du catalogue du CRM et la disponibilité, avec un bouton pour demander un rendez-vous.

![Fiche produit](captures/02-fiche-produit.png)

## 3. Demander un rendez-vous

| Champ | Obligatoire | Règle |
|---|---|---|
| Nom et prénom | oui | au moins 2 caractères |
| Adresse e-mail | oui | adresse valide avec un domaine (ex. `nom@entreprise.fr`) |
| Téléphone | oui | numéro français : `06 12 34 56 78`, `+33 6 12 34 56 78`… |
| Date souhaitée | non | date à venir |
| Votre besoin | oui | 10 à 1 000 caractères (compteur affiché) |

Les erreurs s’affichent en rouge sous le champ concerné, dès que l’on quitte le champ ou à l’envoi :

![Erreurs de saisie](captures/03-formulaire-erreurs-js.png)

Le serveur vérifie de nouveau chaque champ, même si JavaScript est désactivé :

![Erreurs renvoyées par le serveur](captures/04-formulaire-erreurs-serveur.png)

Une fois la demande acceptée, un message de confirmation s’affiche et un e-mail récapitulatif est envoyé au prospect :

![Demande envoyée](captures/05-demande-envoyee.png)

Pour éviter les abus, 5 demandes au maximum peuvent être envoyées par minute depuis une même connexion.

## 4. Traitement des demandes (équipe InfoTools)

1. La demande arrive dans la table `appointment_requests` de la base commune, avec le statut **requested** et sans commercial.
2. Le **responsable** l’affecte au commercial du secteur : statut **assigned**.
3. Le commercial rappelle le prospect sous 48 h et crée le rendez-vous dans le CRM : statut **done**, avec le lien vers le RDV.
4. Chaque étape est enregistrée dans le journal d’audit (qui, quand, quoi).

## 5. Mentions légales

Lien en bas de chaque page. Elles précisent l’usage des données du formulaire et la façon d’exercer ses droits.

![Mentions légales](captures/07-mentions-legales.png)
