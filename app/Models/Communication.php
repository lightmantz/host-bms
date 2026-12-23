<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Communication extends Model
{
    protected $fillable = [
        'customer_id', 'sender_email', 'recipient_email',
        'subject', 'body', 'attachments', 'delivery_status',
        'error_message', 'related_type', 'related_id',
    ];

    protected $casts = ['attachments' => 'array'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function related()
    {
        return $this->morphTo();
    }
}