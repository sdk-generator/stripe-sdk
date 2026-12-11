<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - tax.transaction_line_item.Object
 */
enum TransactionLineItemEnum: string
{
    case TaxtransactionLineItem = 'tax.transaction_line_item';
}
