<?php
declare(strict_types=1);

namespace StripeSDK\Collections\ShippingRateFixedAmount;

use \StripeSDK\DTOs\ShippingRateCurrencyOption;
use \TypedArray\TypedMap;

final class CurrencyOptions extends TypedMap
{
    protected ShippingRateCurrencyOption $type;
}
