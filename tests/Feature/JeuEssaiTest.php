<?php

use App\Models\AppointmentRequest;
use App\Models\AuditLog;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

beforeEach(fn () => $this->seed(DatabaseSeeder::class));

test('le jeu d’essai reprend les comptes du CRM : un responsable et plusieurs commerciaux', function () {
    expect(User::where('role', User::ROLE_RESPONSABLE)->pluck('username')->all())->toBe(['claire.leroy'])
        ->and(User::where('role', User::ROLE_COMMERCIAL)->count())->toBe(3);
});

test('le catalogue reprend les références et les prix du CRM', function () {
    expect(Product::count())->toBe(8)
        ->and(Product::where('sku', 'IT-CRM-PRO')->value('price'))->toBe('390.00');
});

test('la page d’accueil affiche les quatre produits phares dans l’ordre choisi, avec leurs prix', function () {
    $this->get('/')
        ->assertOk()
        ->assertSeeInOrder(['InfoTools CRM Pro', '390,00 €', 'InfoTools Facturation', '240,00 €', 'InfoTools Stock', '290,00 €', 'InfoTools Mobile', '90,00 €'])
        ->assertDontSee('Serveur tour PME');
});

test('chaque commercial a ses propres demandes', function () {
    User::where('role', User::ROLE_COMMERCIAL)->each(
        fn (User $commercial) => expect($commercial->appointmentRequests()->count())->toBeGreaterThanOrEqual(1)
    );

    expect(AppointmentRequest::where('status', AppointmentRequest::STATUS_REQUESTED)->whereNull('assigned_user_id')->count())->toBe(1);
});

test('le journal d’audit contient des INSERT, UPDATE et DELETE', function () {
    expect(AuditLog::distinct()->orderBy('action')->pluck('action')->all())->toBe(['DELETE', 'INSERT', 'UPDATE']);
});

test('les deux requêtes d’analyse renvoient des résultats sur le jeu d’essai', function () {
    // Même requête que docs/requetes-analyse-audit.sql, selon le moteur utilisé.
    $semaine = DB::getDriverName() === 'sqlite' ? "strftime('%Y-%W', created_at)" : 'YEARWEEK(created_at, 1)';

    $rdvModifies = DB::select(<<<SQL
        SELECT table_name, row_id, COUNT(*) AS nb_modifications
        FROM audit_logs
        WHERE table_name IN ('appointments', 'appointment_requests') AND action = 'UPDATE'
        GROUP BY table_name, row_id, {$semaine}
        HAVING COUNT(*) > 2
    SQL);

    $suppressions = DB::select(<<<'SQL'
        SELECT u.name, COUNT(*) AS nb_suppressions
        FROM audit_logs a
        JOIN users u ON u.id = a.user_id
        WHERE a.action = 'DELETE'
        GROUP BY u.id, u.name
        ORDER BY u.name
    SQL);

    expect($rdvModifies)->toHaveCount(1)
        ->and((int) $rdvModifies[0]->nb_modifications)->toBe(4)
        ->and(collect($suppressions)->pluck('name')->all())->toBe(['Claire Leroy', 'David Moreau']);
});

test('les rôles et le commercial affecté sont accessibles depuis les modèles', function () {
    $responsable = User::where('role', User::ROLE_RESPONSABLE)->sole();
    $assigned = AppointmentRequest::where('status', AppointmentRequest::STATUS_ASSIGNED)->firstOrFail();

    expect($responsable->isResponsable())->toBeTrue()
        ->and($assigned->commercial->isResponsable())->toBeFalse()
        ->and($assigned->commercial->role)->toBe(User::ROLE_COMMERCIAL);
});

test('relancer le jeu d’essai ne modifie ni le catalogue ni les comptes existants', function () {
    Product::where('sku', 'IT-CRM-PRO')->update(['price' => '399.00']);

    $this->seed(DatabaseSeeder::class);

    expect(Product::where('sku', 'IT-CRM-PRO')->value('price'))->toBe('399.00')
        ->and(User::count())->toBe(4)
        ->and(Product::count())->toBe(8);
});
