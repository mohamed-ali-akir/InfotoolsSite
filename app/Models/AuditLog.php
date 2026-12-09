<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Ligne du journal d’audit : qui (user_id), quand (created_at), quoi (table_name, row_id, action)
 * et le détail avant → après (changed, en JSON). Le journal ne se modifie jamais : pas de updated_at.
 */
class AuditLog extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'table_name', 'row_id', 'action', 'changed'];

    protected function casts(): array
    {
        return ['changed' => 'array'];
    }

    /**
     * JSON lisible dans les exports : accents et barres obliques non échappés.
     */
    protected function asJson($value, $flags = 0)
    {
        return parent::asJson($value, $flags | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
