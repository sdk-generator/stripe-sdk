<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Checkout\Sessions\Post\ShippingOptions\Item;

enum ShippingRateDataType: string
{
    case FixedAmount = 'fixed_amount';
}
