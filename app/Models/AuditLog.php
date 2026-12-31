<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id', 'action', 'auditable_type', 'auditable_id',
        'previous_values', 'new_values', 'ip_address', 'user_agent',
    ];

    protected $casts = [
        'previous_values' => 'array',
        'new_values'      => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function auditable()
    {
        return $this->morphTo();
    }

    /**
     * Record an audit event.
     */
    public static function record(
        string $action,
        ?Model $model = null,
        array $previous = [],
        array $new = []
    ): self {
        return static::create([
            'user_id'        => auth()->id(),
            'action'         => $action,
            'auditable_type' => $model ? get_class($model) : null,
            'auditable_id'   => $model?->getKey(),
            'previous_values'=> $previous ?: null,
            'new_values'     => $new ?: null,
            'ip_address'     => request()->ip(),
            'user_agent'     => substr((string) request()->userAgent(), 0, 500),
        ]);
    }
}