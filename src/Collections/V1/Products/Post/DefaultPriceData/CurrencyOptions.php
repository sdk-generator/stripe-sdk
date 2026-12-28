<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Products\Post\DefaultPriceData;

use \StripeSDK\DTOs\V1\Products\Post\DefaultPriceData\CurrencyOptions\Item;
use \TypedArray\TypedMap;

final class CurrencyOptions extends TypedMap
{
    protected Item $type;
}
