<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Specifies whether to permit authorizations on this cardholder's cards.
 *
 * Used by:
 * - issuing.cardholder.Status
 * - V1.Issuing.Cardholders.Get.Query.Status
 */
enum IssuingCardholderEnum: string
{
    case Active = 'active';
    case Blocked = 'blocked';
    case Inactive = 'inactive';
}
