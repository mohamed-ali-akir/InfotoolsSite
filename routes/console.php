<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
| Installation et mise à jour en une commande (lancée par « composer setup »).
|  - génère la clé de l'application si elle manque ;
|  - base SQLite absente : crée le fichier, les tables et le jeu d'essai ;
|  - base existante (celle du site ou celle du CRM) : applique seulement les
|    nouvelles migrations, sans rien effacer ;
|  - ancienne base du site (avant l'alignement sur le schéma du CRM, prix en
|    price_cents) : elle est renommée en .ancien puis recréée. Seul le fichier
|    propre au site (database/database.sqlite) est concerné, jamais celui du CRM ;
|  - vide les caches.
*/
Artisan::command('vitrine:installer', function () {
    if (blank(config('app.key'))) {
        $this->call('key:generate', ['--force' => true]);
    }

    $connection = config('database.default');
    $isSqlite = config("database.connections.{$connection}.driver") === 'sqlite';
    $file = config("database.connections.{$connection}.database");

    if ($isSqlite && file_exists($file) && realpath($file) === realpath(database_path('database.sqlite'))
        && Schema::hasTable('migrations')
        && DB::table('migrations')->where('migration', '2026_11_18_000001_create_vitrine_tables')->exists()) {
        DB::disconnect($connection);
        rename($file, $file.'.ancien');
        $this->warn("Ancienne base du site (prix en price_cents) mise de côté : {$file}.ancien");
    }

    $newSqlite = $isSqlite && $file !== ':memory:' && ! file_exists($file);

    if ($newSqlite) {
        $this->info("Création de la base SQLite : {$file}");
        touch($file);
    }

    $this->call('migrate', ['--force' => true]);

    if ($newSqlite) {
        $this->call('db:seed', ['--force' => true]);
    }

    $this->call('optimize:clear');
    $this->info('Site prêt : '.config('app.url'));
})->purpose('Installe ou met à jour le site (clé, base, migrations, caches)');
