<?php

use App\Models\AppointmentRequest;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
| Commande « php artisan vitrine:installer » (lancée par « composer setup ») :
| sur un fichier SQLite temporaire, sans toucher à la base des autres tests.
*/

function utiliserBaseSqlite(string $file): void
{
    // La commande travaille sur la connexion par défaut : on la force en SQLite,
    // même quand la suite de tests tourne sur MySQL.
    config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => $file]);
    DB::purge('sqlite');
}

beforeEach(function () {
    $this->baseTemporaire = sys_get_temp_dir().DIRECTORY_SEPARATOR.'vitrine-installer-'.uniqid().'.sqlite';
});

afterEach(function () {
    DB::purge('sqlite');
    @unlink($this->baseTemporaire);
});

test('sans base, l’installation crée le fichier, les tables et le jeu d’essai', function () {
    utiliserBaseSqlite($this->baseTemporaire);

    $this->artisan('vitrine:installer')->assertSuccessful();

    expect(file_exists($this->baseTemporaire))->toBeTrue()
        ->and(Product::count())->toBe(8)
        ->and(AppointmentRequest::count())->toBeGreaterThan(0);
});

test('relancée sur une base existante, elle ne fait que migrer et ne duplique rien', function () {
    utiliserBaseSqlite($this->baseTemporaire);
    $this->artisan('vitrine:installer')->assertSuccessful();
    $demandes = AppointmentRequest::count();

    $this->artisan('vitrine:installer')->assertSuccessful();

    expect(AppointmentRequest::count())->toBe($demandes)
        ->and(Product::count())->toBe(8);
});

test('une ancienne base du site (prix en price_cents) est mise de côté puis recréée', function () {
    // Fichier temporaire déclaré comme « base du site » : la vraie base n’est jamais touchée.
    config(['vitrine.sqlite_site' => $this->baseTemporaire]);
    touch($this->baseTemporaire);
    utiliserBaseSqlite($this->baseTemporaire);
    DB::statement('create table migrations (id integer primary key, migration varchar, batch integer)');
    DB::table('migrations')->insert(['migration' => '2026_11_18_000001_create_vitrine_tables', 'batch' => 1]);
    DB::statement('create table products (id integer primary key, price_cents integer)');

    try {
        $this->artisan('vitrine:installer')->assertSuccessful();

        expect(file_exists($this->baseTemporaire.'.ancien'))->toBeTrue()
            ->and(Schema::hasColumn('products', 'price'))->toBeTrue()
            ->and(Product::count())->toBe(8);
    } finally {
        @unlink($this->baseTemporaire.'.ancien');
    }
});

test('le fichier SQLite du CRM n’est jamais remplacé, même s’il ressemble à une ancienne base', function () {
    touch($this->baseTemporaire);
    utiliserBaseSqlite($this->baseTemporaire);
    DB::statement('create table migrations (id integer primary key, migration varchar, batch integer)');
    DB::table('migrations')->insert(['migration' => '2026_11_18_000001_create_vitrine_tables', 'batch' => 1]);

    $this->artisan('vitrine:installer');

    expect(file_exists($this->baseTemporaire.'.ancien'))->toBeFalse();
});

test('sur une base partagée déjà remplie (cas du CRM), seule la table du site est ajoutée', function () {
    utiliserBaseSqlite($this->baseTemporaire);
    touch($this->baseTemporaire);
    $this->artisan('migrate', ['--force' => true]);
    $this->artisan('db:seed', ['--class' => 'ProductSeeder', '--force' => true]);
    Schema::drop('appointment_requests');
    DB::table('migrations')->where('migration', 'like', '%appointment_requests%')->delete();

    $this->artisan('vitrine:installer')->assertSuccessful();

    expect(Schema::hasTable('appointment_requests'))->toBeTrue()
        ->and(AppointmentRequest::count())->toBe(0)
        ->and(Product::count())->toBe(8);
});
