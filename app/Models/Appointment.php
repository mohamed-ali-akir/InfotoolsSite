<?php

namespace App\Models;

use App\Observers\AppointmentObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Demande de rendez-vous d’un prospect.
 *
 * Cycle de vie : le site crée la demande (« requested », sans commercial),
 * puis le responsable l’affecte à un commercial depuis le CRM (« assigned »).
 * Toute création, modification ou suppression est tracée dans audit_logs.
 */
#[ObservedBy(AppointmentObserver::class)]
class Appointment extends Model
{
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
        'commercial_id',
    ];

    protected function casts(): array
    {
        return ['preferred_at' => 'datetime'];
    }

    /**
     * Commercial chargé du rendez-vous (null tant que le responsable ne l’a pas affecté).
     *
     * @return BelongsTo<User, $this>
     */
    public function commercial(): BelongsTo
    {
        return $this->belongsTo(User::class, 'commercial_id');
    }

    /**
     * Affecte la demande à un commercial (action du responsable dans le CRM).
     */
    public function assignTo(User $commercial): void
    {
        $this->update([
            'commercial_id' => $commercial->id,
            'status' => self::STATUS_ASSIGNED,
        ]);
    }
}
