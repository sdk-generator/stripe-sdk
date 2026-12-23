<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\ShippingRateCurrencyOption;
use \TypedArray\TypedMap;

final class ShippingRateFixedAmountCurrencyOptions extends TypedMap
{
    protected ShippingRateCurrencyOption $type;
}
