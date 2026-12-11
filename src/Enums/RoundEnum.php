<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * After division, either round the result `up` or `down`.
 *
 * Used by:
 * - transform_quantity.Round
 * - transform_usage.Round
 * - V1.Plans.Post.Transform_usage.Round
 * - V1.Prices.Post.Transform_quantity.Round
 */
enum RoundEnum: string
{
    case Down = 'down';
    case Up = 'up';
}
