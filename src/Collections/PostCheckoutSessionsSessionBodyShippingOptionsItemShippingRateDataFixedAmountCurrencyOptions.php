<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\ShippingOptions\Item\ShippingRateData\FixedAmount\CurrencyOptions\Item;
use \TypedArray\TypedMap;

final class PostCheckoutSessionsSessionBodyShippingOptionsItemShippingRateDataFixedAmountCurrencyOptions extends TypedMap
{
    protected Item $type;
}
