<?php

/*
| Réglages propres au site vitrine.
*/
return [
    /*
    | Produits phares affichés sur la page d’accueil, par référence (colonne sku de la table
    | products du CRM). Le schéma commun n’a pas de colonne « produit phare » : la liste est
    | choisie ici, sans modifier la base. Modifiable dans .env, références séparées par des virgules.
    */
    'featured_skus' => array_values(array_filter(array_map(
        'trim',
        explode(',', env('VITRINE_FEATURED_SKUS', 'IT-CRM-PRO,IT-FACT,IT-STOCK,IT-MOBILE'))
    ))),

    /*
    | Fichier SQLite propre au site. « composer setup » ne remplace une ancienne base
    | (avant l’alignement sur le schéma du CRM) que si c’est ce fichier-là : jamais
    | celui du CRM. Les tests le remplacent par un fichier temporaire.
    */
    'sqlite_site' => database_path('database.sqlite'),
];
