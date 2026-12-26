<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ApiKey extends Model
{
    protected $fillable = ['workspace_id', 'name', 'key_hash', 'last_used_at', 'revoked_at'];

    protected $casts = [
        'last_used_at' => 'datetime',
        'revoked_at' => 'datetime',
    ];

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    /**
     * Creates a key and returns the raw value once. Only the hash is stored.
     */
    public static function issue(Workspace $workspace, string $name): array
    {
        $raw = 'wzr_'.Str::random(40);

        $key = static::create([
            'workspace_id' => $workspace->id,
            'name' => $name,
            'key_hash' => hash('sha256', $raw),
        ]);

        return [$key, $raw];
    }

    public static function findByRawKey(string $raw): ?self
    {
        return static::where('key_hash', hash('sha256', $raw))->with('workspace')->first();
    }
}
