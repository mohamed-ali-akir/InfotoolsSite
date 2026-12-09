<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Catalogue InfoTools, identique au jeu d’essai du CRM (database/sql/jeu-essai-mysql.sql du dépôt CRM) :
 * mêmes références (sku) et mêmes prix HT.
 *
 * firstOrCreate : sur la base commune, les produits du CRM existent déjà et ne sont pas modifiés.
 */
class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // [référence, nom, description, prix HT en euros, stock]
        $products = [
            ['IT-CRM-PRO', 'InfoTools CRM Pro', 'Licence annuelle du CRM, par utilisateur', '390.00', 500],
            ['IT-FACT', 'InfoTools Facturation', 'Module de facturation et devis, licence annuelle', '240.00', 500],
            ['IT-STOCK', 'InfoTools Stock', 'Gestion des stocks multi-entrepôts, licence annuelle', '290.00', 500],
            ['IT-MOBILE', 'InfoTools Mobile', 'Application mobile commerciaux, par appareil', '90.00', 1000],
            ['SRV-TOUR-1', 'Serveur tour PME', 'Serveur 8 cœurs, 32 Go RAM, 2 × 1 To RAID 1', '2150.00', 12],
            ['NAS-4B', 'NAS 4 baies', 'Stockage réseau pour sauvegardes, 4 × 4 To', '980.00', 20],
            ['SW-24P', 'Switch 24 ports PoE', 'Switch administrable gigabit, 24 ports PoE+', '420.00', 35],
            ['PREST-INST', 'Installation sur site', 'Journée d’installation et de paramétrage par un technicien', '650.00', 100],
        ];

        foreach ($products as [$sku, $name, $description, $price, $stock]) {
            Product::firstOrCreate(
                ['sku' => $sku],
                ['name' => $name, 'description' => $description, 'price' => $price, 'stock' => $stock],
            );
        }
    }
}
