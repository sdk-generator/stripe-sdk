<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Specifies which status the token should be updated to.
 *
 * Used by:
 * - V1.Issuing.Tokens.ByToken.Post.Status
 */
enum ByTokenEnum: string
{
    case Active = 'active';
    case Deleted = 'deleted';
    case Suspended = 'suspended';
}
