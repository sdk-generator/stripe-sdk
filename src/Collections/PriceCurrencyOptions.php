<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\CurrencyOption;
use \TypedArray\TypedMap;

final class PriceCurrencyOptions extends TypedMap
{
    protected CurrencyOption $type;
}
