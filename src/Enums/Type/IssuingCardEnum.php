<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of the card.
 *
 * Used by:
 * - issuing.card.Type
 * - V1.Issuing.Cards.Get.Query.Type
 * - V1.Issuing.Cards.Post.Type
 */
enum IssuingCardEnum: string
{
    case Physical = 'physical';
    case Virtual = 'virtual';
}
