<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * The status of the quote.
 *
 * Used by:
 * - quote.Status
 * - V1.Quotes.Get.Query.Status
 */
enum QuoteEnum: string
{
    case Accepted = 'accepted';
    case Canceled = 'canceled';
    case Draft = 'draft';
    case Open = 'open';
}
