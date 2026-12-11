<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - exchange_rate.Object
 */
enum ExchangeRateEnum: string
{
    case ExchangeRate = 'exchange_rate';
}
