<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| Demandes de rendez-vous déposées sur le site vitrine (mission 3).
|
| Table dédiée, comme le propose docs/SCHEMA-COMMUN.md du CRM : la table appointments
| du CRM exige un client et un commercial, que le visiteur n’a pas encore.
| Cycle : requested (déposée) → assigned (le responsable choisit le commercial)
|         → done (le RDV a été créé dans le CRM, appointment_id renseigné).
|
| Seule migration propre au site : sur la base commune, c’est la seule que
| « php artisan migrate » exécute.
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointment_requests', function (Blueprint $table) {
            $table->id();
            $table->string('prospect_name', 100);
            $table->string('prospect_email', 150);
            $table->string('prospect_phone', 20);
            $table->text('message');
            $table->dateTime('preferred_at')->nullable();
            $table->string('status', 20)->default('requested')->index();
            // Commercial choisi par le responsable (null tant que la demande n’est pas affectée).
            $table->foreignId('assigned_user_id')->nullable()->constrained('users')->nullOnDelete();
            // RDV créé dans le CRM à partir de la demande.
            $table->foreignId('appointment_id')->nullable()->constrained('appointments')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_requests');
    }
};
