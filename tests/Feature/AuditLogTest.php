<?php

use App\Models\AppointmentRequest;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('l’affectation par le responsable est tracée en UPDATE avec l’avant et l’après', function () {
    $responsable = User::factory()->responsable()->create();
    $commercial = User::factory()->create();
    $request = AppointmentRequest::factory()->create();

    $this->actingAs($responsable);
    $request->assignTo($commercial);

    $log = AuditLog::where('action', 'UPDATE')->sole();
    expect($log->user_id)->toBe($responsable->id)
        ->and($log->table_name)->toBe('appointment_requests')
        ->and($log->row_id)->toBe($request->id)
        ->and($log->changed['before'])->toEqual(['assigned_user_id' => null, 'status' => 'requested'])
        ->and($log->changed['after'])->toEqual(['assigned_user_id' => $commercial->id, 'status' => 'assigned']);
});

test('une sauvegarde sans changement n’ajoute aucune ligne', function () {
    $request = AppointmentRequest::factory()->create();

    $request->save();

    expect(AuditLog::count())->toBe(1);
});

test('un simple touch (seul updated_at change) n’ajoute aucune ligne', function () {
    $request = AppointmentRequest::factory()->create();
    $this->travel(1)->minutes();

    $request->touch();

    expect(AuditLog::count())->toBe(1);
});

test('la suppression est tracée en DELETE avec l’état avant', function () {
    $commercial = User::factory()->create();
    $request = AppointmentRequest::factory()->create(['prospect_email' => 'hugo@example.com']);

    $this->actingAs($commercial);
    $request->delete();

    $log = AuditLog::where('action', 'DELETE')->sole();
    expect($log->user_id)->toBe($commercial->id)
        ->and($log->changed['before']['prospect_email'])->toBe('hugo@example.com')
        ->and($log->changed['after'])->toBeNull();
});
