<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Checkout\Sessions\BySession\Post\ShippingOptions\Item\ShippingRateData\FixedAmount;

use \StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\ShippingOptions\Item\ShippingRateData\FixedAmount\CurrencyOptions\Item;
use \TypedArray\TypedMap;

final class CurrencyOptions extends TypedMap
{
    protected Item $type;
}
