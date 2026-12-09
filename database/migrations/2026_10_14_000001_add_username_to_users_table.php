<?php

// COPIE CONFORME de la migration du dépôt CRM (mohamed-ali-akir/infotools), même nom de fichier.
// Sur la base commune, elle est déjà enregistrée dans la table migrations : Laravel ne la rejoue pas.
// Sur une base autonome (essai local, tests), elle recrée exactement le schéma du CRM.
// En cas d’évolution du schéma côté CRM, recopier le fichier ici.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| Ajoute à la table users (créée par Laravel) les colonnes propres au projet :
| username = identifiant AD (sAMAccountName), role = commercial ou responsable.
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique();
            $table->string('role', 20)->default('commercial'); // commercial | responsable (groupe AD)
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // l'index unique d'abord : SQLite refuse de retirer une colonne encore indexée
            // (MySQL retirait l'index avec la colonne, d'où un retour arrière qui ne marchait qu'en MySQL)
            $table->dropUnique(['username']);
            $table->dropColumn(['username', 'role']);
        });
    }
};
