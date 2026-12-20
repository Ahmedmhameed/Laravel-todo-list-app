<?php

namespace App\Exceptions;

use DomainException;

/**
 * Thrown when an ownership transfer is not allowed: the successor is not a member,
 * is the current owner, or the person handing over is not an owner.
 */
class OwnershipTransferException extends DomainException {}
