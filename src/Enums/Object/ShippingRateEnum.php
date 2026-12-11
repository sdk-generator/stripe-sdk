<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - shipping_rate.Object
 */
enum ShippingRateEnum: string
{
    case ShippingRate = 'shipping_rate';
}
