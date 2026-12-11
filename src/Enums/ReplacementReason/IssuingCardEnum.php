<?php

declare(strict_types=1);

namespace StripeSDK\Enums\ReplacementReason;

/**
 * The reason why the previous card needed to be replaced.
 *
 * Used by:
 * - issuing.card.Replacement_reason
 */
enum IssuingCardEnum: string
{
    case Damaged = 'damaged';
    case Expired = 'expired';
    case FulfillmentError = 'fulfillment_error';
    case Lost = 'lost';
    case Stolen = 'stolen';
}
