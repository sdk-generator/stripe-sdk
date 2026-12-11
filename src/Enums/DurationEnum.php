<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * One of `forever`, `once`, or `repeating`. Describes how long a customer who applies this coupon will get the discount.
 *
 * Used by:
 * - coupon.Duration
 * - V1.Coupons.Post.Duration
 */
enum DurationEnum: string
{
    case Forever = 'forever';
    case Once = 'once';
    case Repeating = 'repeating';
}
