<?php

use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeAppointment(): Appointment
{
    return Appointment::create([
        'prospect_name' => 'Hugo Bernard',
        'prospect_email' => 'hugo@example.com',
        'prospect_phone' => '04 78 22 31 40',
        'message' => 'Notre facturation est encore sur tableur.',
        'status' => Appointment::STATUS_REQUESTED,
    ]);
}

test('l’affectation par le responsable est tracée en UPDATE avec l’avant et l’après', function () {
    $responsable = User::factory()->responsable()->create();
    $commercial = User::factory()->create();
    $appointment = makeAppointment();

    $this->actingAs($responsable);
    $appointment->assignTo($commercial);

    $log = AuditLog::where('action', 'UPDATE')->sole();
    expect($log->user_id)->toBe($responsable->id)
        ->and($log->row_id)->toBe($appointment->id)
        ->and($log->changed['before'])->toEqual(['commercial_id' => null, 'status' => 'requested'])
        ->and($log->changed['after'])->toEqual(['commercial_id' => $commercial->id, 'status' => 'assigned']);
});

test('une sauvegarde sans changement n’ajoute aucune ligne', function () {
    $appointment = makeAppointment();

    $appointment->save();

    expect(AuditLog::count())->toBe(1);
});

test('la suppression est tracée en DELETE avec l’état avant', function () {
    $commercial = User::factory()->create();
    $appointment = makeAppointment();

    $this->actingAs($commercial);
    $appointment->delete();

    $log = AuditLog::where('action', 'DELETE')->sole();
    expect($log->user_id)->toBe($commercial->id)
        ->and($log->changed['before']['prospect_email'])->toBe('hugo@example.com')
        ->and($log->changed['after'])->toBeNull();
});

test('un simple touch (seul updated_at change) n’ajoute aucune ligne', function () {
    $appointment = makeAppointment();
    $this->travel(1)->minutes();

    $appointment->touch();

    expect(AuditLog::count())->toBe(1);
});
