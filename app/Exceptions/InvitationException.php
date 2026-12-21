<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * An invitation cannot be used (accepted, declined, expired, revoked, wrong account, archived
 * team). The message is meant for the person, so the controllers show it as is.
 */
class InvitationException extends RuntimeException {}
