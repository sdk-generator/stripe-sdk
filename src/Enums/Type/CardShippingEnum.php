<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Packaging options.
 *
 * Used by:
 * - issuing_card_shipping.Type
 * - V1.Issuing.Cards.Post.Shipping.Type
 * - V1.Issuing.Cards.ByCard.Post.Shipping.Type
 */
enum CardShippingEnum: string
{
    case Bulk = 'bulk';
    case Individual = 'individual';
}
