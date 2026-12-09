<?php

use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

beforeEach(fn () => $this->seed(DatabaseSeeder::class));

test('le jeu d’essai contient un responsable et plusieurs commerciaux', function () {
    expect(User::where('role', User::ROLE_RESPONSABLE)->count())->toBe(1)
        ->and(User::where('role', User::ROLE_COMMERCIAL)->count())->toBeGreaterThanOrEqual(2);
});

test('le catalogue présente quatre produits phares InfoTools', function () {
    expect(Product::where('is_featured', true)->pluck('name')->all())
        ->toBe(['InfoTools CRM', 'InfoTools Facturation', 'InfoTools Stock', 'InfoTools Mobile']);
});

test('chaque commercial a ses propres rendez-vous', function () {
    User::where('role', User::ROLE_COMMERCIAL)->each(
        fn (User $commercial) => expect($commercial->appointments()->count())->toBeGreaterThanOrEqual(1)
    );

    expect(Appointment::where('status', Appointment::STATUS_REQUESTED)->whereNull('commercial_id')->count())->toBe(1);
});

test('le journal d’audit contient des INSERT, UPDATE et DELETE', function () {
    expect(AuditLog::distinct()->orderBy('action')->pluck('action')->all())->toBe(['DELETE', 'INSERT', 'UPDATE']);
});

test('les deux requêtes d’analyse renvoient des résultats sur le jeu d’essai', function () {
    // Même requête que docs/requetes-analyse-audit.sql, selon le moteur utilisé.
    $semaine = DB::getDriverName() === 'sqlite' ? "strftime('%Y-%W', created_at)" : 'YEARWEEK(created_at, 1)';

    $rdvModifies = DB::select(<<<SQL
        SELECT row_id, COUNT(*) AS nb_modifications
        FROM audit_logs
        WHERE table_name = 'appointments' AND action = 'UPDATE'
        GROUP BY row_id, {$semaine}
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
        ->and(collect($suppressions)->pluck('name')->all())->toBe(['Claire Dubois', 'Thomas Lefèvre']);
});

test('les rôles et le commercial affecté sont accessibles depuis les modèles', function () {
    $responsable = User::where('role', User::ROLE_RESPONSABLE)->sole();
    $assigned = Appointment::where('status', Appointment::STATUS_ASSIGNED)->firstOrFail();

    expect($responsable->isResponsable())->toBeTrue()
        ->and($assigned->commercial->isResponsable())->toBeFalse()
        ->and($assigned->commercial->role)->toBe(User::ROLE_COMMERCIAL);
});
