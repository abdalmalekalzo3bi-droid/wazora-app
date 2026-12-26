<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    protected $fillable = [
        'workspace_id', 'whatsapp_number_id', 'contact_id',
        'assigned_user_id', 'unread_count', 'last_message_at',
    ];

    protected $casts = ['last_message_at' => 'datetime'];

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function number(): BelongsTo
    {
        return $this->belongsTo(WhatsAppNumber::class, 'whatsapp_number_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->orderBy('created_at');
    }

    /**
     * WhatsApp allows free-form replies only within 24h of the customer's last message.
     */
    public function isInServiceWindow(): bool
    {
        $last = $this->contact->last_inbound_at;

        return $last !== null && $last->gt(now()->subHours(24));
    }
}
