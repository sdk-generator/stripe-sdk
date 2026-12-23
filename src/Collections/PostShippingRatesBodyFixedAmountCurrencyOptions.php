<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\ShippingRates\Post\FixedAmount\CurrencyOptions\Item;
use \TypedArray\TypedMap;

final class PostShippingRatesBodyFixedAmountCurrencyOptions extends TypedMap
{
    protected Item $type;
}
