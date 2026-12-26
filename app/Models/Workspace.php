<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Workspace extends Model
{
    protected $fillable = ['name', 'country', 'support_email', 'plan', 'agent_limit', 'number_limit'];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withPivot('role');
    }

    public function numbers(): HasMany
    {
        return $this->hasMany(WhatsAppNumber::class);
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }

    public function templates(): HasMany
    {
        return $this->hasMany(MessageTemplate::class);
    }

    public function apiKeys(): HasMany
    {
        return $this->hasMany(ApiKey::class);
    }

    /**
     * Subscription state is read from Cashier once billing is wired up.
     * Until then, a workspace is treated as unsubscribed.
     */
    public function hasActiveSubscription(): bool
    {
        return $this->plan !== null && $this->subscribed_at !== null;
    }
}
