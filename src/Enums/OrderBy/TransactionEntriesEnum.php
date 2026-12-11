<?php

declare(strict_types=1);

namespace StripeSDK\Enums\OrderBy;

/**
 * Used by:
 * - V1.Treasury.TransactionEntries.Get.Query.Order_by
 */
enum TransactionEntriesEnum: string
{
    case Created = 'created';
    case EffectiveAt = 'effective_at';
}
