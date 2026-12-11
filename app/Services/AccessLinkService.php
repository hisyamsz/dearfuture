<?php

namespace App\Services;

use App\Enums\AccessLinkRole;
use App\Models\Letter;
use App\Models\LetterAccessLink;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccessLinkService
{
    public function generatePlainCode(): string
    {
        return bin2hex(random_bytes(32));
    }

    public function hashCode(string $plainCode): string
    {
        return hash('sha256', trim($plainCode));
    }

    public function issueLink(
        Letter $letter,
        AccessLinkRole $role,
        ?CarbonInterface $expiresAt = null,
        bool $revokeExisting = true,
    ): string {
        if ($revokeExisting) {
            LetterAccessLink::query()
                ->where('letter_id', $letter->id)
                ->where('role', $role->value)
                ->whereNull('revoked_at')
                ->update(['revoked_at' => now('UTC')]);
        }

        $plainCode = $this->generatePlainCode();

        LetterAccessLink::query()->create([
            'letter_id' => $letter->id,
            'role' => $role,
            'code_hash' => $this->hashCode($plainCode),
            'expires_at' => $expiresAt,
        ]);

        return $plainCode;
    }

    /**
     * @param  list<AccessLinkRole>  $allowedRoles
     */
    public function resolveValidLink(
        string $plainCode,
        array $allowedRoles,
        bool $excludeSecretContent = false,
    ): ?LetterAccessLink {
        $link = $this->resolveAnyLink($plainCode, $allowedRoles, $excludeSecretContent);

        if ($link === null || ! $link->isActive()) {
            return null;
        }

        return $link;
    }

    /**
     * @param  list<AccessLinkRole>  $allowedRoles
     */
    public function resolveValidLinkOrAbort(
        string $plainCode,
        array $allowedRoles,
        bool $excludeSecretContent = false,
    ): LetterAccessLink {
        $link = $this->resolveValidLink($plainCode, $allowedRoles, $excludeSecretContent);

        abort_if($link === null, 404);

        return $link;
    }

    /**
     * Resolves a link by code and role even if expired, used, or revoked.
     *
     * @param  list<AccessLinkRole>  $allowedRoles
     */
    public function resolveAnyLink(
        string $plainCode,
        array $allowedRoles,
        bool $excludeSecretContent = false,
    ): ?LetterAccessLink {
        if (trim($plainCode) === '') {
            return null;
        }

        $roleValues = array_map(static fn (AccessLinkRole $role): string => $role->value, $allowedRoles);

        $query = LetterAccessLink::query()
            ->where('code_hash', $this->hashCode($plainCode))
            ->whereIn('role', $roleValues);

        if ($excludeSecretContent) {
            $query->with([
                'letter' => static fn (BelongsTo $relation): BelongsTo => $relation->withoutSecretContent(),
            ]);
        } else {
            $query->with('letter');
        }

        return $query->first();
    }

    public function markUsedAndRevoked(LetterAccessLink $link): void
    {
        $now = now('UTC');

        $link->forceFill([
            'used_at' => $now,
            'revoked_at' => $now,
        ])->save();
    }
}
