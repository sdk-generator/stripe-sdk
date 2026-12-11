<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - issuing.transaction.Object
 */
enum IssuingTransactionEnum: string
{
    case Issuingtransaction = 'issuing.transaction';
}
