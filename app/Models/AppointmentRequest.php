<?php

namespace App\Models;

use App\Observers\AppointmentRequestObserver;
use Database\Factories\AppointmentRequestFactory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Demande de rendez-vous déposée par un prospect sur le site (table appointment_requests).
 *
 * Cycle de vie : le site crée la demande (« requested », sans commercial),
 * le responsable l’affecte à un commercial (« assigned »), puis le RDV est créé
 * dans la table appointments du CRM (« done », appointment_id renseigné).
 * Toute création, modification ou suppression est tracée dans audit_logs.
 */
#[ObservedBy(AppointmentRequestObserver::class)]
class AppointmentRequest extends Model
{
    /** @use HasFactory<AppointmentRequestFactory> */
    use HasFactory;

    public const STATUS_REQUESTED = 'requested';

    public const STATUS_ASSIGNED = 'assigned';

    public const STATUS_DONE = 'done';

    protected $fillable = [
        'prospect_name',
        'prospect_email',
        'prospect_phone',
        'message',
        'preferred_at',
        'status',
        'assigned_user_id',
        'appointment_id',
    ];

    protected function casts(): array
    {
        return ['preferred_at' => 'datetime'];
    }

    /**
     * Commercial chargé de la demande (null tant que le responsable ne l’a pas affectée).
     *
     * @return BelongsTo<User, $this>
     */
    public function commercial(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    /**
     * Affecte la demande à un commercial (action du responsable).
     */
    public function assignTo(User $commercial): void
    {
        $this->update([
            'assigned_user_id' => $commercial->id,
            'status' => self::STATUS_ASSIGNED,
        ]);
    }
}
