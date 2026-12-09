<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Catalogue InfoTools : les logiciels de la suite et l’offre d’infrastructure.
 * Les quatre premiers sont les produits phares affichés sur la page d’accueil.
 */
class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // [nom, description, prix en centimes HT, stock (licences ou unités), produit phare ?]
        $products = [
            ['InfoTools CRM', 'Suivi complet de la relation client : prospects, clients, contacts et rendez-vous, avec tableaux de bord et export PDF des indicateurs.', 49000, 150, true],
            ['InfoTools Facturation', 'Devis, factures et avoirs générés depuis la fiche client, calcul automatique des marges et relances des impayés.', 39000, 120, true],
            ['InfoTools Stock', 'Gestion du catalogue produits et des stocks en temps réel, alertes de réapprovisionnement et inventaires.', 29000, 8, true],
            ['InfoTools Mobile', 'Application Android pour les commerciaux : agenda des rendez-vous et rappels avant chaque visite.', 15000, 300, true],
            ['InfoTools Extranet', 'Portail web des commerciaux : rendez-vous à venir, fiches produits et historique d’achat de chaque client.', 19000, 0, false],
            ['Pack Infrastructure', 'Dimensionnement et installation du serveur, du réseau et des sauvegardes nécessaires à la suite InfoTools.', 350000, 5, false],
        ];

        foreach ($products as [$name, $description, $priceCents, $stock, $isFeatured]) {
            Product::updateOrCreate(
                ['slug' => str($name)->slug()->toString()],
                [
                    'name' => $name,
                    'description' => $description,
                    'price_cents' => $priceCents,
                    'stock' => $stock,
                    'is_featured' => $isFeatured,
                ],
            );
        }
    }
}
