<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Jeu d’essai du site vitrine.
 *
 * - Base autonome (essai local, tests) : crée le catalogue et les comptes du CRM, puis le scénario de demandes.
 * - Base commune : le catalogue et les comptes viennent du jeu d’essai du CRM ; firstOrCreate ne modifie rien
 *   de ce qui existe déjà. Seules les demandes de rendez-vous sont ajoutées.
 *
 * Les événements Eloquent restent actifs (pas de WithoutModelEvents) :
 * chaque opération du scénario alimente donc la table audit_logs.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ProductSeeder::class);

        // Mêmes comptes que le CRM (identifiants AD). Mot de passe local « password » (voir README).
        $accounts = [
            ['claire.leroy', 'Claire Leroy', User::ROLE_RESPONSABLE],
            ['alice.martin', 'Alice Martin', User::ROLE_COMMERCIAL],
            ['bob.durand', 'Bob Durand', User::ROLE_COMMERCIAL],
            ['david.moreau', 'David Moreau', User::ROLE_COMMERCIAL],
        ];

        foreach ($accounts as [$username, $name, $role]) {
            User::firstOrCreate(
                ['username' => $username],
                ['name' => $name, 'email' => $username.'@corp.local', 'role' => $role, 'password' => 'password'],
            );
        }

        $this->call(AppointmentRequestSeeder::class);
    }
}
