<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The nature of the transaction.
 *
 * Used by:
 * - issuing.transaction.Type
 * - V1.Issuing.Transactions.Get.Query.Type
 */
enum IssuingTransactionEnum: string
{
    case Capture = 'capture';
    case Refund = 'refund';
}
