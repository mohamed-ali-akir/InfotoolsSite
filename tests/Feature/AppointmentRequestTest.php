<?php

use App\Models\AppointmentRequest;
use App\Models\AuditLog;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * @return array<string, string>
 */
function validAppointmentPayload(array $overrides = []): array
{
    return array_merge([
        'prospect_name' => 'Camille Martin',
        'prospect_email' => 'camille@example.com',
        'prospect_phone' => '06 12 34 56 78',
        'message' => 'Nous cherchons un CRM pour suivre nos clients.',
    ], $overrides);
}

test('la page d’accueil affiche uniquement les produits phares, avec leur prix', function () {
    Product::create(['name' => 'InfoTools CRM Pro', 'sku' => 'IT-CRM-PRO', 'description' => 'd', 'price' => '390.00', 'stock' => 500]);
    Product::create(['name' => 'Produit caché', 'sku' => 'CACHE', 'description' => 'd', 'price' => '5.00', 'stock' => 5]);

    $this->get('/')
        ->assertOk()
        ->assertSee('InfoTools CRM Pro')
        ->assertSee('390,00 €')
        ->assertDontSee('>0,00 €', false)
        ->assertDontSee('Produit caché');
});

test('une demande valide est enregistrée dans appointment_requests et journalisée en INSERT', function () {
    $this->post(route('appointments.store'), validAppointmentPayload())
        ->assertRedirect(route('home').'#rendez-vous')
        ->assertSessionHas('status');

    $request = AppointmentRequest::firstOrFail();
    expect($request->status)->toBe('requested')
        ->and($request->assigned_user_id)->toBeNull();

    $log = AuditLog::firstOrFail();
    expect($log->action)->toBe('INSERT')
        ->and($log->user_id)->toBeNull()
        ->and($log->ip)->toBe('127.0.0.1')
        ->and($log->created_at)->not->toBeNull()
        ->and($log->table_name)->toBe('appointment_requests')
        ->and($log->row_id)->toBe($request->id)
        ->and($log->changed['after']['prospect_email'])->toBe('camille@example.com');
});

test('les saisies invalides sont refusées côté serveur', function (array $overrides, string $field) {
    $this->post(route('appointments.store'), validAppointmentPayload($overrides))
        ->assertSessionHasErrors($field);

    expect(AppointmentRequest::count())->toBe(0);
})->with([
    'e-mail invalide' => [['prospect_email' => 'pas-un-mail'], 'prospect_email'],
    'e-mail sans domaine' => [['prospect_email' => 'camille@localhost'], 'prospect_email'],
    'e-mail manquant' => [['prospect_email' => ''], 'prospect_email'],
    'téléphone invalide' => [['prospect_phone' => '12345'], 'prospect_phone'],
    'téléphone avec lettres' => [['prospect_phone' => '06 12 AB 56 78'], 'prospect_phone'],
    'message trop court' => [['message' => 'Salut'], 'message'],
    'message trop long' => [['message' => str_repeat('a', 1001)], 'message'],
    'date passée' => [['preferred_at' => '2020-01-01 10:00'], 'preferred_at'],
    'injection SQL dans le téléphone' => [['prospect_phone' => "0612345678' OR '1'='1"], 'prospect_phone'],
    'robot (champ piège rempli)' => [['website' => 'http://spam.test'], 'website'],
]);

test('le statut et le commercial ne peuvent pas être imposés par le visiteur', function () {
    $this->post(route('appointments.store'), validAppointmentPayload(['status' => 'assigned', 'assigned_user_id' => 1]));

    $request = AppointmentRequest::firstOrFail();
    expect($request->status)->toBe('requested')
        ->and($request->assigned_user_id)->toBeNull();
});

test('le script injecté est échappé à l’affichage', function () {
    $this->from('/')->post(route('appointments.store'), validAppointmentPayload(['prospect_name' => '<script>alert(1)</script>', 'prospect_email' => 'x']));

    $this->followingRedirects()->get('/')->assertDontSee('<script>alert(1)</script>', false);
});

test('le dépôt de demandes est limité à 5 par minute', function () {
    foreach (range(1, 5) as $ignored) {
        $this->post(route('appointments.store'), validAppointmentPayload())->assertRedirect();
    }

    $this->post(route('appointments.store'), validAppointmentPayload())->assertStatus(429);
});
