<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * The delivery status of the card.
 *
 * Used by:
 * - issuing_card_shipping.Status
 */
enum CardShippingEnum: string
{
    case Canceled = 'canceled';
    case Delivered = 'delivered';
    case Failure = 'failure';
    case Pending = 'pending';
    case Returned = 'returned';
    case Shipped = 'shipped';
    case Submitted = 'submitted';
}
