<?php

declare(strict_types=1);

namespace StripeSDK\Enums\ReplacementReason;

/**
 * If `replacement_for` is specified, this should indicate why that card is being replaced.
 *
 * Used by:
 * - V1.Issuing.Cards.Post.Replacement_reason
 */
enum IssuingCardsEnum: string
{
    case Damaged = 'damaged';
    case Expired = 'expired';
    case Lost = 'lost';
    case Stolen = 'stolen';
}
