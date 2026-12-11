<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * The current status of this order.
 *
 * Used by:
 * - climate.order.Status
 */
enum ClimateOrderEnum: string
{
    case AwaitingFunds = 'awaiting_funds';
    case Canceled = 'canceled';
    case Confirmed = 'confirmed';
    case Delivered = 'delivered';
    case Open = 'open';
}
