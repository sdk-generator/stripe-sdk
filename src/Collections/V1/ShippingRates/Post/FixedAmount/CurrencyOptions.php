<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\ShippingRates\Post\FixedAmount;

use \StripeSDK\DTOs\V1\ShippingRates\Post\FixedAmount\CurrencyOptions\Item;
use \TypedArray\TypedMap;

final class CurrencyOptions extends TypedMap
{
    protected Item $type;
}
