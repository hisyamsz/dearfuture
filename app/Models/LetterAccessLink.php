<?php

namespace App\Models;

use App\Enums\AccessLinkRole;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LetterAccessLink extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'letter_id',
        'role',
        'code_hash',
        'expires_at',
        'used_at',
        'revoked_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'role' => AccessLinkRole::class,
            'expires_at' => 'datetime',
            'used_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function letter(): BelongsTo
    {
        return $this->belongsTo(Letter::class);
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function isActive(): bool
    {
        return $this->revoked_at === null
            && $this->used_at === null
            && ! $this->isExpired();
    }
}
