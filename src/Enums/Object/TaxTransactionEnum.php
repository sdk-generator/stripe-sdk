<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - tax.transaction.Object
 */
enum TaxTransactionEnum: string
{
    case Taxtransaction = 'tax.transaction';
}
