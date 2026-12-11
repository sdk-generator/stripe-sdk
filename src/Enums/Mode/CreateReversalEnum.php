<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Mode;

/**
 * If `partial`, the provided line item or shipping cost amounts are reversed. If `full`, the original transaction is fully reversed.
 *
 * Used by:
 * - V1.Tax.Transactions.CreateReversal.Post.Mode
 */
enum CreateReversalEnum: string
{
    case Full = 'full';
    case Partial = 'partial';
}
