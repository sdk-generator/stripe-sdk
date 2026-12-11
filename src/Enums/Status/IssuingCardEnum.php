<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Whether authorizations can be approved on this card. May be blocked from activating cards depending on past-due Cardholder requirements. Defaults to `inactive`.
 *
 * Used by:
 * - issuing.card.Status
 * - V1.Issuing.Cards.Get.Query.Status
 * - V1.Issuing.Cards.ByCard.Post.Status
 */
enum IssuingCardEnum: string
{
    case Active = 'active';
    case Canceled = 'canceled';
    case Inactive = 'inactive';
}
