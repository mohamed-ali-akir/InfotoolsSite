<?php

namespace App\Observers;

use App\Models\AppointmentRequest;
use App\Models\AuditLog;

/**
 * Journal d’audit de la table appointment_requests, au format commun aux quatre applications :
 * qui (user_id), quand (created_at), quoi (table_name, row_id, action), avant → après (changed), d’où (ip).
 *
 * Le site ne produit que des INSERT (demandes des visiteurs, user_id null).
 * UPDATE et DELETE sont aussi tracés pour l’affectation par le responsable.
 */
class AppointmentRequestObserver
{
    public function created(AppointmentRequest $request): void
    {
        $this->log($request, 'INSERT', null, $request->getAttributes());
    }

    public function updated(AppointmentRequest $request): void
    {
        // Seuls les champs réellement modifiés sont conservés (hors updated_at).
        $after = collect($request->getChanges())->except('updated_at');

        if ($after->isEmpty()) {
            return;
        }

        $before = $after->keys()->mapWithKeys(fn (string $field) => [$field => $request->getOriginal($field)]);

        $this->log($request, 'UPDATE', $before->all(), $after->all());
    }

    public function deleted(AppointmentRequest $request): void
    {
        $this->log($request, 'DELETE', $request->getAttributes(), null);
    }

    /**
     * @param  array<string, mixed>|null  $before
     * @param  array<string, mixed>|null  $after
     */
    private function log(AppointmentRequest $request, string $action, ?array $before, ?array $after): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'table_name' => $request->getTable(),
            'row_id' => $request->getKey(),
            'action' => $action,
            'changed' => ['before' => $before, 'after' => $after],
            // Adresse du visiteur ; null quand l’action vient de la ligne de commande (jeu d’essai).
            'ip' => app()->runningInConsole() && ! app()->runningUnitTests() ? null : request()->ip(),
        ]);
    }
}
