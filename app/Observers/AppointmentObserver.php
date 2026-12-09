<?php

namespace App\Observers;

use App\Models\Appointment;
use App\Models\AuditLog;

/**
 * Journal d’audit de la table appointments : qui, quand, quoi (avant → après).
 *
 * Le site vitrine ne produit que des INSERT (demandes des visiteurs, user_id null).
 * UPDATE et DELETE sont aussi tracés pour que le jeu d’essai et le CRM, qui partage
 * la même base, alimentent le même journal.
 */
class AppointmentObserver
{
    public function created(Appointment $appointment): void
    {
        $this->log($appointment, 'INSERT', null, $appointment->getAttributes());
    }

    public function updated(Appointment $appointment): void
    {
        // Seuls les champs réellement modifiés sont conservés (hors updated_at).
        $after = collect($appointment->getChanges())->except('updated_at');

        if ($after->isEmpty()) {
            return;
        }

        $before = $after->keys()->mapWithKeys(fn (string $field) => [$field => $appointment->getOriginal($field)]);

        $this->log($appointment, 'UPDATE', $before->all(), $after->all());
    }

    public function deleted(Appointment $appointment): void
    {
        $this->log($appointment, 'DELETE', $appointment->getAttributes(), null);
    }

    /**
     * @param  array<string, mixed>|null  $before
     * @param  array<string, mixed>|null  $after
     */
    private function log(Appointment $appointment, string $action, ?array $before, ?array $after): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'table_name' => $appointment->getTable(),
            'row_id' => $appointment->getKey(),
            'action' => $action,
            'changed' => ['before' => $before, 'after' => $after],
        ]);
    }
}
