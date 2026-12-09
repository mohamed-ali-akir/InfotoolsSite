<?php

use App\Mail\AppointmentReceived;
use App\Models\Appointment;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

test('la fiche produit s’affiche', function () {
    $product = Product::create(['name' => 'InfoTools Stock', 'slug' => 'infotools-stock', 'description' => 'Gestion des stocks.', 'price_cents' => 29000, 'stock' => 3, 'is_featured' => true]);

    $this->get(route('products.show', $product))
        ->assertOk()
        ->assertSee('InfoTools Stock')
        ->assertSee('290,00 €')
        ->assertSee('Dernières licences');
});

test('un produit inconnu renvoie une erreur 404', function () {
    $this->get('/produits/inconnu')->assertNotFound();
});

test('les mentions légales sont accessibles', function () {
    $this->get(route('legal'))->assertOk()->assertSee('Mentions légales')->assertDontSee('à compléter');
});

test('la page d’accueil présente InfoTools', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('<title>InfoTools', false)
        ->assertSee('InfoTools développe et vend une suite de logiciels de gestion');
});

test('un e-mail de confirmation est envoyé au prospect', function () {
    Mail::fake();

    $this->post(route('appointments.store'), [
        'prospect_name' => 'Camille Martin',
        'prospect_email' => 'camille@example.com',
        'prospect_phone' => '06 12 34 56 78',
        'message' => 'Nous cherchons un CRM pour suivre nos clients.',
    ]);

    Mail::assertSent(AppointmentReceived::class, fn ($mail) => $mail->hasTo('camille@example.com'));
});

test('la date souhaitée est écrite en français dans l’e-mail', function () {
    $appointment = Appointment::create([
        'prospect_name' => 'Camille Martin',
        'prospect_email' => 'camille@example.com',
        'prospect_phone' => '06 12 34 56 78',
        'message' => 'Nous cherchons un CRM pour suivre nos clients.',
        'preferred_at' => '2030-03-04 10:00',
    ]);

    (new AppointmentReceived($appointment))->assertSeeInHtml('lundi 4 mars 2030 à 10h00');
});

test('une vraie photo du produit est utilisée en priorité', function () {
    $photo = public_path('images/products/infotools-test.jpg');
    file_put_contents($photo, 'jpg');

    try {
        $product = new Product(['name' => 'InfoTools CRM', 'slug' => 'infotools-test']);
        expect($product->imageUrl())->toEndWith('images/products/infotools-test.jpg');
    } finally {
        unlink($photo);
    }
});
