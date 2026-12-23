<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\CurrencyOption;
use \TypedArray\TypedMap;

final class PriceCurrencyOptions extends TypedMap
{
    protected CurrencyOption $type;
}
