<?php

namespace App\Exceptions;

use App\Services\AccountDeletionImpact;
use DomainException;

/**
 * An account deletion was requested without the exact counts, or with counts that no
 * longer match. Nothing was deleted. The real counts are attached.
 */
class UnconfirmedAccountDeletionException extends DomainException
{
    public function __construct(public readonly AccountDeletionImpact $impact)
    {
        parent::__construct('Confirm the exact counts to delete your account. '.$impact->message());
    }
}
