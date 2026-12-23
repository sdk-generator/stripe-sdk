<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Checkout\Sessions\BySession\Post\ShippingOptions\Item;

enum ShippingRateDataTaxBehavior: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
    case Unspecified = 'unspecified';
}
