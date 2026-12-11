<?php

declare(strict_types=1);

namespace StripeSDK\Enums\CancellationReason;

/**
 * Reason for the cancellation of this order.
 *
 * Used by:
 * - climate.order.Cancellation_reason
 */
enum ClimateOrderEnum: string
{
    case Expired = 'expired';
    case ProductUnavailable = 'product_unavailable';
    case Requested = 'requested';
}
