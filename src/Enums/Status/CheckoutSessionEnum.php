<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * The status of the Checkout Session, one of `open`, `complete`, or `expired`.
 *
 * Used by:
 * - checkout.session.Status
 * - V1.Checkout.Sessions.Get.Query.Status
 */
enum CheckoutSessionEnum: string
{
    case Complete = 'complete';
    case Expired = 'expired';
    case Open = 'open';
}
