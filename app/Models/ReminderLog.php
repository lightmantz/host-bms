<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReminderLog extends Model
{
    protected $fillable = [
        'remindable_type', 'remindable_id', 'reminder_type',
        'recipient_email', 'status', 'response', 'sent_at',
    ];

    protected $casts = ['sent_at' => 'datetime'];

    public function remindable()
    {
        return $this->morphTo();
    }
}