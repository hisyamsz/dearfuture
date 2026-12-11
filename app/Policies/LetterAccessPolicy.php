<?php

namespace App\Policies;

use App\Enums\AccessLinkRole;
use App\Enums\LetterStatus;
use App\Models\LetterAccessLink;

class LetterAccessPolicy
{
    public function manage(LetterAccessLink $link): bool
    {
        return $link->role === AccessLinkRole::Manage;
    }

    public function mutateScheduled(LetterAccessLink $link): bool
    {
        return $link->role === AccessLinkRole::Manage
            && $link->letter->status === LetterStatus::Scheduled;
    }

    public function deleteDelivered(LetterAccessLink $link): bool
    {
        return $link->role === AccessLinkRole::SenderOpen;
    }
}
