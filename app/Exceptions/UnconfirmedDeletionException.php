<?php

namespace App\Exceptions;

use App\Services\DeletionImpact;
use DomainException;

/**
 * A hard delete was requested without the exact task and subtask counts, or with
 * counts that no longer match. Nothing was deleted. The real counts are attached.
 */
class UnconfirmedDeletionException extends DomainException
{
    public function __construct(public readonly DeletionImpact $impact, string $kind, string $name)
    {
        parent::__construct('Confirm the exact counts to delete. '.$impact->message($kind, $name));
    }
}
