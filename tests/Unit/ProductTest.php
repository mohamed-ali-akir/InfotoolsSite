<?php

use App\Models\Product;

test('le prix est affiché au format français', function (int $cents, string $expected) {
    expect((new Product(['price_cents' => $cents]))->formattedPrice())->toBe($expected);
})->with([
    'centaines' => [29000, '290,00 €'],
    'milliers' => [350000, '3 500,00 €'],
    'centimes' => [1999, '19,99 €'],
]);

test('la disponibilité dépend du stock', function (int $stock, string $expected) {
    expect((new Product(['stock' => $stock]))->availabilityLabel())->toBe($expected);
})->with([
    'rupture' => [0, 'Sur commande'],
    'stock faible' => [10, 'Dernières licences'],
    'disponible' => [11, 'Disponible'],
]);

test('l’illustration est choisie d’après le nom du produit', function (string $name, string $expected) {
    expect(Product::illustrationFor($name))->toBe($expected);
})->with([
    ['InfoTools CRM', 'crm'],
    ['InfoTools Facturation', 'facturation'],
    ['Pack Infrastructure', 'serveur'],
    ['Produit inconnu', 'generique'],
]);
