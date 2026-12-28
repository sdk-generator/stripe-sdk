<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Price;

use \StripeSDK\DTOs\CurrencyOption;
use \TypedArray\TypedMap;

final class CurrencyOptions extends TypedMap
{
    protected CurrencyOption $type;
}
