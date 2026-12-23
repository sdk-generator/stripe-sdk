<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Prices\Post\CurrencyOptions\Item;
use \TypedArray\TypedMap;

final class PostPricesBodyCurrencyOptions extends TypedMap
{
    protected Item $type;
}
