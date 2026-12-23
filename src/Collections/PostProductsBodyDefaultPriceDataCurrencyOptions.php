<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Products\Post\DefaultPriceData\CurrencyOptions\Item;
use \TypedArray\TypedMap;

final class PostProductsBodyDefaultPriceDataCurrencyOptions extends TypedMap
{
    protected Item $type;
}
