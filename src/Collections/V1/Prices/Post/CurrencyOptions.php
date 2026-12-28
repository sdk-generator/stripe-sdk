<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Prices\Post;

use \StripeSDK\DTOs\V1\Prices\Post\CurrencyOptions\Item;
use \TypedArray\TypedMap;

final class CurrencyOptions extends TypedMap
{
    protected Item $type;
}
