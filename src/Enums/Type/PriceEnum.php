<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * One of `one_time` or `recurring` depending on whether the price is for a one-time purchase or a recurring (subscription) purchase.
 *
 * Used by:
 * - price.Type
 * - V1.Prices.Get.Query.Type
 */
enum PriceEnum: string
{
    case OneTime = 'one_time';
    case Recurring = 'recurring';
}
