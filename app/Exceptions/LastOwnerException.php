<?php

namespace App\Exceptions;

use DomainException;

/**
 * Thrown when an operation would leave a team without an owner. The owner must
 * transfer ownership (or delete the team) first.
 */
class LastOwnerException extends DomainException
{
    public function __construct(string $message = 'A team must keep at least one owner. Transfer ownership first.')
    {
        parent::__construct($message);
    }
}
