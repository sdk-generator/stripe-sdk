<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - treasury.received_credit.Object
 */
enum ReceivedCreditEnum: string
{
    case TreasuryreceivedCredit = 'treasury.received_credit';
}
