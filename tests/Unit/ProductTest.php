<?php

use App\Models\Product;

test('le prix (colonne price du CRM, en euros) est affiché au format français', function (string $price, string $expected) {
    expect((new Product(['price' => $price]))->formattedPrice())->toBe($expected);
})->with([
    'centaines' => ['390.00', '390,00 €'],
    'milliers' => ['2150.00', '2 150,00 €'],
    'centimes' => ['19.99', '19,99 €'],
]);

test('la disponibilité dépend du stock', function (int $stock, string $expected) {
    expect((new Product(['stock' => $stock]))->availabilityLabel())->toBe($expected);
})->with([
    'rupture' => [0, 'Sur commande'],
    'stock faible' => [10, 'Stock limité'],
    'disponible' => [11, 'Disponible'],
]);

test('l’illustration est choisie d’après le nom du produit', function (string $name, string $expected) {
    expect(Product::illustrationFor($name))->toBe($expected);
})->with([
    ['InfoTools CRM Pro', 'crm'],
    ['NAS 4 baies', 'serveur'],
    ['InfoTools Facturation', 'facturation'],
    ['Pack Infrastructure', 'serveur'],
    ['Produit inconnu', 'generique'],
]);
