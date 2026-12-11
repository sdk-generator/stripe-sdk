<?php

declare(strict_types=1);

namespace StripeSDK\Enums\CancellationReason;

/**
 * Reason why the `status` of this card is `canceled`.
 *
 * Used by:
 * - V1.Issuing.Cards.ByCard.Post.Cancellation_reason
 */
enum ByCardEnum: string
{
    case Lost = 'lost';
    case Stolen = 'stolen';
}
