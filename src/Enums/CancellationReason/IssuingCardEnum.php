<?php

declare(strict_types=1);

namespace StripeSDK\Enums\CancellationReason;

/**
 * The reason why the card was canceled.
 *
 * Used by:
 * - issuing.card.Cancellation_reason
 */
enum IssuingCardEnum: string
{
    case DesignRejected = 'design_rejected';
    case FulfillmentError = 'fulfillment_error';
    case Lost = 'lost';
    case Stolen = 'stolen';
}
