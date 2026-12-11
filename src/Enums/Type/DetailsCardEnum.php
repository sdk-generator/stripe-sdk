<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of refund. This can be `refund`, `reversal`, or `pending`.
 *
 * Used by:
 * - refund_destination_details_card.Type
 */
enum DetailsCardEnum: string
{
    case Pending = 'pending';
    case Refund = 'refund';
    case Reversal = 'reversal';
}
