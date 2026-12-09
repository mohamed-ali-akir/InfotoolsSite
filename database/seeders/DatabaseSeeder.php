<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Jeu d’essai complet : catalogue, comptes internes et scénario de rendez-vous.
 *
 * Les événements Eloquent restent actifs (pas de WithoutModelEvents) :
 * chaque opération du scénario alimente donc la table audit_logs.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ProductSeeder::class);

        // Mot de passe de tous les comptes du jeu d’essai : « password » (voir README).
        $accounts = [
            ['Claire Dubois', 'claire.dubois@infotools.local', User::ROLE_RESPONSABLE],
            ['Julien Morel', 'julien.morel@infotools.local', User::ROLE_COMMERCIAL],
            ['Sarah Benali', 'sarah.benali@infotools.local', User::ROLE_COMMERCIAL],
            ['Thomas Lefèvre', 'thomas.lefevre@infotools.local', User::ROLE_COMMERCIAL],
        ];

        foreach ($accounts as [$name, $email, $role]) {
            User::factory()->create(['name' => $name, 'email' => $email, 'role' => $role]);
        }

        $this->call(AppointmentSeeder::class);
    }
}
