<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * The usage state of the token.
 *
 * Used by:
 * - issuing.token.Status
 * - V1.Issuing.Tokens.Get.Query.Status
 */
enum IssuingTokenEnum: string
{
    case Active = 'active';
    case Deleted = 'deleted';
    case Requested = 'requested';
    case Suspended = 'suspended';
}
