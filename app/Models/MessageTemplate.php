<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MessageTemplate extends Model
{
    protected $table = 'message_templates';

    protected $fillable = [
        'workspace_id', 'name', 'language', 'category',
        'components', 'meta_status', 'rejection_reason',
    ];

    protected $casts = ['components' => 'array'];

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    public function isApproved(): bool
    {
        return $this->meta_status === 'approved';
    }
}
