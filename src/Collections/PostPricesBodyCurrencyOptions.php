<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostPricesBodyCurrencyOptionsItem;
use \TypedArray\TypedMap;

final class PostPricesBodyCurrencyOptions extends TypedMap
{
    protected PostPricesBodyCurrencyOptionsItem $type;
}
