<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\ShippingOptions\Item\ShippingRateData\FixedAmount\CurrencyOptions\Item;
use \TypedArray\TypedMap;

final class PostCheckoutSessionsBodyShippingOptionsItemShippingRateDataFixedAmountCurrencyOptions extends TypedMap
{
    protected Item $type;
}
