<?php

namespace App\Exceptions;

use DomainException;

/**
 * The user is the only owner of a team that has other members. They must transfer
 * ownership first (TeamService::transferOwnership). Nothing was changed.
 */
class AccountDeletionBlockedException extends DomainException
{
    /**
     * @param  list<string>  $teamNames
     */
    public function __construct(public readonly array $teamNames)
    {
        parent::__construct(sprintf(
            'You are the only owner of %s, which %s other members. Transfer ownership first, then delete your account.',
            collect($teamNames)->map(fn (string $name): string => '"'.$name.'"')->join(', ', ' and '),
            count($teamNames) === 1 ? 'has' : 'have',
        ));
    }
}
