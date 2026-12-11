<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - payout.Object
 */
enum PayoutEnum: string
{
    case Payout = 'payout';
}
