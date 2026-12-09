<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

/**
 * Scénario réaliste sur plusieurs commerciaux, pour vérifier les droits et le journal d’audit :
 *  1. huit prospects déposent une demande sur le site (INSERT, sans utilisateur connecté) ;
 *  2. le responsable en affecte six, deux par commercial (UPDATE par le responsable) ;
 *  3. Julien Morel déplace trois fois le même rendez-vous dans la semaine (requête d’analyse n° 1) ;
 *  4. Sarah Benali clôt un rendez-vous ;
 *  5. le responsable supprime un doublon et Thomas Lefèvre un rendez-vous annulé (requête n° 2).
 * La demande de Chloé Lambert reste « requested » : elle attend l’affectation par le responsable.
 */
class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $responsable = User::where('role', User::ROLE_RESPONSABLE)->firstOrFail();
        [$julien, $sarah, $thomas] = User::where('role', User::ROLE_COMMERCIAL)->orderBy('id')->get()->all();

        // 1. Demandes déposées depuis le site vitrine (visiteur anonyme).
        Auth::forgetUser();

        $requests = collect([
            ['Camille Martin', 'camille.martin@librairie-martin.fr', '06 12 34 56 78', 'Nous cherchons un CRM pour suivre nos clients professionnels et nos devis.', 3],
            ['Hugo Bernard', 'h.bernard@garage-bernard.fr', '04 78 22 31 40', 'Notre facturation est encore sur tableur, nous voulons passer à un logiciel.', 4],
            ['Léa Petit', 'lea.petit@cabinet-petit.fr', '+33 6 45 18 90 12', 'Cabinet comptable de 12 personnes, besoin d’un audit de notre infrastructure.', 5],
            ['Nicolas Roux', 'nicolas@roux-distribution.fr', '07 81 55 63 20', 'Grossiste en fournitures, nous voulons gérer nos stocks et nos commerciaux.', 6],
            ['Inès Fontaine', 'ines.fontaine@agence-fontaine.fr', '06 98 76 54 32', 'Agence immobilière, nos agents ont besoin d’un agenda mobile partagé.', 7],
            ['Mathis Girard', 'mathis.girard@btp-girard.fr', '05 56 40 12 87', 'Entreprise de BTP, nous voulons un extranet pour nos chefs de chantier.', 8],
            ['Chloé Lambert', 'chloe.lambert@lambert-sas.fr', '06 33 21 47 58', 'Demande d’une démonstration de la suite complète pour notre direction.', 10],
            ['Chloé Lambert', 'chloe.lambert@lambert-sas.fr', '06 33 21 47 58', 'Demande d’une démonstration de la suite complète pour notre direction.', 10],
        ])->map(fn (array $request) => Appointment::create([
            'prospect_name' => $request[0],
            'prospect_email' => $request[1],
            'prospect_phone' => $request[2],
            'message' => $request[3],
            'preferred_at' => now()->addDays($request[4])->setTime(10, 0),
            'status' => Appointment::STATUS_REQUESTED,
        ]));

        // 2. Le responsable affecte six demandes, deux par commercial.
        Auth::setUser($responsable);

        foreach ([$julien, $julien, $sarah, $sarah, $thomas, $thomas] as $index => $commercial) {
            $requests[$index]->assignTo($commercial);
        }

        // 3. Julien Morel déplace trois fois le rendez-vous de Camille Martin.
        Auth::setUser($julien);

        foreach ([14, 16, 9] as $hour) {
            $requests[0]->update(['preferred_at' => $requests[0]->preferred_at->copy()->setTime($hour, 30)]);
        }

        // 4. Sarah Benali a réalisé son rendez-vous avec Léa Petit.
        Auth::setUser($sarah);
        $requests[2]->update(['status' => Appointment::STATUS_DONE]);

        // 5. Suppressions : un doublon (responsable) et un rendez-vous annulé par le prospect (Thomas Lefèvre).
        Auth::setUser($responsable);
        $requests[7]->delete();

        Auth::setUser($thomas);
        $requests[5]->delete();

        Auth::forgetUser();
    }
}
