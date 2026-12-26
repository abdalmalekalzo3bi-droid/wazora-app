<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatsAppNumber extends Model
{
    protected $table = 'whatsapp_numbers';

    protected $fillable = [
        'workspace_id', 'phone_number_id', 'display_phone_number', 'waba_id',
        'access_token', 'status', 'quality_rating', 'messaging_limit',
    ];

    // Tokens are encrypted at rest. Never expose them in API responses.
    protected $casts = [
        'access_token' => 'encrypted',
    ];

    protected $hidden = ['access_token'];

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }
}
